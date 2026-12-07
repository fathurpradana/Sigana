<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\View\View;

class WaterLevelReportController extends Controller
{
    public function index(): View
    {
        return $this->page();
    }

    public function store(Request $request)
    {
        $requiredColumns = ['photo_path', 'photo_mime_type', 'measurement_confidence', 'measurement_reference'];
        $canSaveReport = Schema::hasTable('water_level_reports') && collect($requiredColumns)->every(
            fn (string $column): bool => Schema::hasColumn('water_level_reports', $column)
        );

        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.required' => 'Pilih foto atau ambil foto patokan tinggi air terlebih dahulu.',
            'photo.image' => 'File yang dipilih harus berupa gambar.',
            'photo.mimes' => 'Gunakan foto JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $imageBytes = file_get_contents($data['photo']->getRealPath());
        if (! is_string($imageBytes)) {
            return back()->withErrors(['photo' => 'Foto tidak bisa dibaca. Coba pilih atau ambil foto lagi.'])->withInput();
        }

        $previewData = 'data:'.$data['photo']->getMimeType().';base64,'.base64_encode($imageBytes);
        $formData = [];

        if (! config('services.gemini.key')) {
            return $this->analysisFailure($request, 'Analisis foto belum dikonfigurasi. Periksa GEMINI_API_KEY, lalu coba lagi.', 503, $previewData, $formData);
        }

        $model = config('services.gemini.model', 'gemini-3.8-flash');
        $prompt = <<<'PROMPT'
Perkirakan tinggi genangan air dari foto untuk laporan banjir. Ini hanya perkiraan awal, bukan alat ukur resmi.
HANYA berikan angka centimeter jika foto jelas menampilkan penggaris, papan ukur banjir, atau patokan vertikal lain yang memiliki skala/ukuran nyata dan garis permukaan air dapat dibandingkan secara langsung dengan patokan itu. Jangan menebak centimeter dari roda, pintu, orang, kendaraan, atau objek umum yang ukurannya tidak diketahui. Jangan menyimpulkan skala dari perspektif kamera.
Jika tidak ada patokan berskala yang terbaca, foto terlalu buram, atau batas permukaan air tidak terlihat jelas, set can_measure=false dan estimated_cm=null. Jangan mengarang bacaan.
Balas hanya JSON valid dengan bentuk tepat: {"can_measure":true,"reference_visible":true,"estimated_cm":35.0,"confidence":"Tinggi|Sedang|Rendah","reference_description":"nama patokan dan posisi garis air terhadap skala","summary":"perkiraan singkat dan keterbatasannya"}. Jika tidak dapat diukur, gunakan estimated_cm=null dan jelaskan sebabnya di summary. Nilai centimeter harus antara 0 dan 2000.
PROMPT;

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent';
        $payload = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => [
                        'mime_type' => $data['photo']->getMimeType(),
                        'data' => base64_encode($imageBytes),
                    ]],
                ],
            ]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.1,
                'maxOutputTokens' => 500,
            ],
        ];

        try {
            $response = null;
            $retryableStatuses = [500, 502, 503, 504];

            for ($attempt = 1; $attempt <= 3; $attempt++) {
                try {
                    $response = Http::connectTimeout(10)
                        ->timeout(45)
                        ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                        ->post($url, $payload);
                } catch (ConnectionException $exception) {
                    if ($attempt === 3) {
                        throw $exception;
                    }
                    usleep(500_000 * (2 ** ($attempt - 1)));

                    continue;
                }

                if (! in_array($response->status(), $retryableStatuses, true) || $attempt === 3) {
                    break;
                }
                usleep((600_000 * (2 ** ($attempt - 1))) + random_int(0, 250_000));
            }

            if (! $response->successful()) {
                $message = match ($response->status()) {
                    503 => 'Layanan Gemini sedang penuh. Foto belum disimpan; tunggu sebentar lalu coba lagi.',
                    429 => 'Batas permintaan Gemini tercapai. Tunggu sebentar lalu coba lagi.',
                    default => 'Analisis foto belum berhasil. Foto belum disimpan; periksa koneksi lalu coba lagi.',
                };
                Log::warning('SIGANA water level image analysis failed.', ['status' => $response->status()]);

                return $this->analysisFailure($request, $message, $response->status() === 429 ? 429 : 503, $previewData, $formData);
            }
        } catch (ConnectionException $exception) {
            Log::warning('SIGANA water level analysis could not connect to the AI provider.');

            return $this->analysisFailure($request, 'Layanan analisis tidak dapat dijangkau. Foto belum disimpan; periksa internet dan coba lagi.', 503, $previewData, $formData);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $analysis = is_string($text) ? json_decode($text, true) : null;
        $estimate = is_array($analysis) ? ($analysis['estimated_cm'] ?? null) : null;
        $canMeasure = is_array($analysis)
            && ($analysis['can_measure'] ?? false) === true
            && ($analysis['reference_visible'] ?? false) === true
            && is_numeric($estimate)
            && (float) $estimate > 0
            && (float) $estimate <= 2000;

        if (! $canMeasure) {
            $summary = is_array($analysis) ? trim(strip_tags((string) ($analysis['summary'] ?? 'Patokan ukuran tidak terbaca.'))) : 'Hasil analisis tidak dapat dibaca.';

            return $this->analysisFailure($request, 'Belum bisa mengukur foto ini. '.$summary.' Sertakan penggaris atau papan ukur dengan skala yang terlihat jelas.', 422, $previewData, $formData);
        }

        $confidence = in_array($analysis['confidence'] ?? '', ['Tinggi', 'Sedang', 'Rendah'], true)
            ? $analysis['confidence']
            : 'Rendah';
        $reference = mb_substr(trim(strip_tags((string) ($analysis['reference_description'] ?? 'Patokan ukur terlihat'))), 0, 255);
        $summary = mb_substr(trim(strip_tags((string) ($analysis['summary'] ?? 'Perkiraan dibaca dari patokan pada foto.'))), 0, 500);

        $saved = false;
        $saveFailed = false;
        if ($canSaveReport) {
            $photoPath = null;
            try {
                $photoPath = $data['photo']->store('water-level-reports', 'local');
                DB::table('water_level_reports')->insert([
                    'user_id' => auth()->id(),
                    'disaster_id' => null,
                    'location_name' => null,
                    'water_level_cm' => round((float) $estimate, 2),
                    'latitude' => null,
                    'longitude' => null,
                    'notes' => null,
                    'photo_path' => $photoPath,
                    'photo_mime_type' => $data['photo']->getMimeType(),
                    'measurement_confidence' => $confidence,
                    'measurement_reference' => $reference,
                    // Use the public status so a successful AI estimate is visible immediately.
                    // reviewed_by and reviewed_at remain null: this is not an admin review.
                    'verification_status' => 'Disetujui',
                    'measured_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $saved = true;
            } catch (Throwable $exception) {
                $saveFailed = true;
                if ($photoPath) {
                    Storage::disk('local')->delete($photoPath);
                }
                Log::error('SIGANA water-level analysis succeeded but report could not be saved.', ['exception' => $exception]);
            }
        }

        $waterEstimate = [
            'water_level_cm' => round((float) $estimate, 2),
            'confidence' => $confidence,
            'reference' => $reference,
            'summary' => $summary,
            'location_name' => null,
        ];
        $message = $saved
            ? 'Hasil analisis langsung tampil dan sudah tercatat di database.'
            : ($saveFailed
                ? 'Hasil tampil langsung di sini, tetapi laporan gagal tersimpan. Periksa log Laravel untuk detailnya.'
                : 'Hasil tampil langsung di sini, tetapi laporan belum tersimpan karena tabel/kolom Pantau Air belum siap.');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'saved' => $saved,
                'message' => $message,
                'estimate' => $waterEstimate,
            ]);
        }

        return redirect()->route('water-level.index')
            ->with('status', $message)
            ->with('water_estimate', $waterEstimate);
    }

    private function analysisFailure(Request $request, string $message, int $status, string $previewData, array $formData)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $message], $status);
        }

        return $this->page([
            'previewData' => $previewData,
            'formData' => $formData,
            'analysisError' => $message,
        ]);
    }

    public function photo(int $id)
    {
        abort_unless(Schema::hasTable('water_level_reports'), 404);
        abort_unless(
            Schema::hasColumn('water_level_reports', 'photo_path')
            && Schema::hasColumn('water_level_reports', 'photo_mime_type'),
            404
        );

        $report = DB::table('water_level_reports')->where('id', $id)->first([
            'user_id', 'photo_path', 'photo_mime_type', 'verification_status',
        ]);
        abort_unless($report && $report->photo_path, 404);

        $isOwner = auth()->check() && (int) auth()->id() === (int) $report->user_id;
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
        abort_unless($report->verification_status === 'Disetujui' || $isOwner || $isAdmin, 404);

        $path = Storage::disk('local')->path($report->photo_path);
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => $report->photo_mime_type ?: 'image/jpeg',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    private function page(array $state = []): View
    {
        $hasTable = Schema::hasTable('water_level_reports');
        $requiredColumns = ['photo_path', 'photo_mime_type', 'measurement_confidence', 'measurement_reference'];
        $hasPhotoColumns = $hasTable && collect($requiredColumns)->every(
            fn (string $column): bool => Schema::hasColumn('water_level_reports', $column)
        );
        $reports = collect();
        $myReports = collect();

        if ($hasTable) {
            $reportColumns = [
                'w.id', 'w.location_name', 'w.water_level_cm', 'w.latitude', 'w.longitude',
                'w.notes', 'w.measured_at', 'd.title as disaster_title',
            ];
            if ($hasPhotoColumns) {
                $reportColumns = array_merge($reportColumns, [
                    'w.photo_path', 'w.measurement_confidence', 'w.measurement_reference',
                ]);
            }

            $reports = DB::table('water_level_reports as w')
                ->leftJoin('disasters as d', 'd.id', '=', 'w.disaster_id')
                ->where('w.verification_status', 'Disetujui')
                ->where('w.measured_at', '>=', now()->subHours(24))
                ->orderByDesc('w.measured_at')
                ->simplePaginate(10, $reportColumns, 'water_page')
                ->withQueryString();

            if (auth()->check()) {
                $myReportColumns = ['id', 'location_name', 'water_level_cm', 'verification_status', 'measured_at'];
                if ($hasPhotoColumns) {
                    $myReportColumns[] = 'photo_path';
                }

                $myReports = DB::table('water_level_reports')
                    ->where('user_id', auth()->id())
                    ->orderByDesc('measured_at')
                    ->limit(5)
                    ->get($myReportColumns);
            }
        }

        return view('water-level.index', array_merge([
            'hasTable' => $hasTable,
            'hasPhotoColumns' => $hasPhotoColumns,
            'reports' => $reports,
            'myReports' => $myReports,
            'formData' => [],
        ], $state));
    }
}
