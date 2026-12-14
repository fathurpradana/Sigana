<?php

namespace App\Http\Controllers;

use App\Services\GeminiVisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class WaterLevelReportController extends Controller
{
    public static function classifyLevel(float $cm): array
    {
        if ($cm >= 100) {
            return [
                'label' => 'Berbahaya',
                'tone' => 'danger',
                'icon' => '⛔',
                'meter_percent' => 95,
                'vehicle_access' => 'Lumpuh total — tidak dapat dilalui kendaraan biasa',
                'impact' => 'Banjir sangat dalam (di atas pinggang/dada), berisiko tinggi menyeret arus dan merendam bangunan.',
                'actions' => [
                    'Segera evakuasi ke tempat yang lebih tinggi atau posko evakuasi resmi.',
                    'Putuskan aliran listrik (MCB) dan amankan tabung gas sebelum meninggalkan rumah.',
                    'Jangan memaksakan diri melintasi arus banjir.',
                    'Segera hubungi layanan darurat 112 atau BPBD/SAR setempat jika terjebak.',
                ],
            ];
        }

        if ($cm >= 50) {
            return [
                'label' => 'Siaga',
                'tone' => 'alert',
                'icon' => '⚠',
                'meter_percent' => min(85, max(58, (int) round(55 + (($cm - 50) / 50) * 30))),
                'vehicle_access' => 'Tidak aman untuk motor dan sebagian besar mobil',
                'impact' => 'Banjir setinggi lutut hingga pinggang, berisiko masuk ke rumah dan membawa arus.',
                'actions' => [
                    'Matikan aliran listrik pada area yang mulai terendam air.',
                    'Siapkan tas siaga bencana dan pantau jalur evakuasi terdekat.',
                    'Hindari berjalan di arus deras; prioritaskan keselamatan anak-anak dan lansia.',
                    'Hubungi petugas atau 112 apabila air terus meningkat.',
                ],
            ];
        }

        if ($cm >= 20) {
            return [
                'label' => 'Waspada',
                'tone' => 'warning',
                'icon' => '▲',
                'meter_percent' => min(52, max(28, (int) round(28 + (($cm - 20) / 30) * 24))),
                'vehicle_access' => 'Berisiko bagi sepeda motor dan mobil rendah (potensi mogok)',
                'impact' => 'Genangan setinggi betis hingga bawah lutut, mulai menghambat akses jalan warga.',
                'actions' => [
                    'Hindari menerjang genangan dengan motor atau mobil rendah.',
                    'Pindahkan barang elektronik dan dokumen penting ke posisi lebih tinggi.',
                    'Pantau terus kenaikan air dan informasi resmi BPBD setempat.',
                ],
            ];
        }

        return [
            'label' => 'Tidak Berbahaya',
            'tone' => 'safe',
            'icon' => '✓',
            'meter_percent' => max(8, min(22, (int) round(($cm / 20) * 22))),
            'vehicle_access' => 'Masih dapat dilalui pejalan kaki dan kendaraan dengan hati-hati',
            'impact' => 'Genangan dangkal setinggi mata kaki, belum membahayakan namun perlu diwaspadai jika hujan berlanjut.',
            'actions' => [
                'Tetap berhati-hati terhadap permukaan jalan licin dan saluran air yang tertutup.',
                'Pantau curah hujan bila hujan deras masih berlangsung.',
                'Jauhi kabel atau instalasi listrik di sekitar genangan.',
            ],
        ];
    }

    public function index(): View
    {
        return $this->page();
    }

    public function store(Request $request, GeminiVisionService $gemini)
    {
        $requiredColumns = ['photo_path', 'photo_mime_type', 'measurement_confidence', 'measurement_reference'];
        $canSaveReport = Schema::hasTable('water_level_reports') && collect($requiredColumns)->every(
            fn (string $column): bool => Schema::hasColumn('water_level_reports', $column)
        );

        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.required' => 'Pilih atau ambil foto kondisi banjir terlebih dahulu.',
            'photo.image' => 'File yang dipilih harus berupa gambar.',
            'photo.mimes' => 'Gunakan foto JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $imageBytes = file_get_contents($data['photo']->getRealPath());
        if (! is_string($imageBytes)) {
            return back()->withErrors(['photo' => 'Foto tidak bisa dibaca. Coba pilih atau ambil foto lagi.'])->withInput();
        }

        $previewData = 'data:'.$data['photo']->getMimeType().';base64,'.base64_encode($imageBytes);

        if (! $gemini->isConfigured()) {
            return $this->analysisFailure($request, 'Analisis foto belum dikonfigurasi. Periksa GEMINI_API_KEY, lalu coba lagi.', 503, $previewData);
        }

        $prompt = <<<'PROMPT'
Analisis foto banjir atau genangan air untuk mendeteksi perkiraan ketinggian air (dalam centimeter) dan risiko bencana di lokasi foto. Ini adalah estimasi visual awal untuk pemantauan cepat bencana.
Gunakan patokan visual apa saja yang terlihat di foto untuk memperkirakan tinggi air:
- Jika ada papan ukur banjir atau penggaris berskala, gunakan bacaan skalanya (confidence: "Tinggi").
- Jika tidak ada papan ukur, perkirakan secara realistis menggunakan objek referensi di sekitar air, seperti tubuh orang dewasa (mata kaki ~10-15 cm, betis ~25-35 cm, lutut ~45-55 cm, paha ~65-75 cm, pinggang ~90-100 cm, dada ~120-135 cm), roda motor/mobil, pintu/tiang rumah, pagar, atau trotoar (confidence: "Sedang" jika referensi jelas, atau "Rendah" jika perkiraan kasar).
HANYA set can_measure=false dan estimated_cm=null jika foto sama sekali tidak memperlihatkan genangan air/banjir atau terlalu gelap/buram hingga air tidak terlihat.
Balas hanya JSON valid dengan bentuk tepat: {"can_measure":true,"estimated_cm":50.0,"confidence":"Tinggi|Sedang|Rendah","reference_description":"objek referensi yang dipakai (misal: setinggi lutut orang dewasa di foto)","water_condition":"kondisi air dan lingkungan terdampak secara singkat (maks 120 karakter)","risks":["maksimal 3 risiko bahaya nyata yang terlihat di foto"],"summary":"ringkasan singkat kondisi banjir di foto (maks 2 kalimat)"}. Nilai centimeter harus antara 1 dan 2000.
PROMPT;

        $visionResult = $gemini->analyzeImageJson(
            $prompt,
            $imageBytes,
            (string) $data['photo']->getMimeType(),
            0.15,
            650,
            'SIGANA water level image analysis'
        );

        if (! $visionResult['ok']) {
            if ($visionResult['reason'] === 'connection') {
                return $this->analysisFailure($request, 'Layanan analisis tidak dapat dijangkau saat ini. Periksa koneksi internet lalu coba lagi.', 503, $previewData);
            }

            if ($visionResult['reason'] === 'http') {
                $message = match ($visionResult['status']) {
                    503 => 'Layanan Gemini sedang padat. Tunggu beberapa detik lalu coba lagi.',
                    429 => 'Batas permintaan Gemini tercapai. Tunggu sebentar lalu coba lagi.',
                    default => 'Analisis foto belum berhasil. Periksa koneksi lalu coba lagi.',
                };

                return $this->analysisFailure($request, $message, $visionResult['status'] === 429 ? 429 : 503, $previewData);
            }

            return $this->analysisFailure($request, 'Belum bisa memperkirakan tinggi air dari foto ini. Pastikan foto memperlihatkan kondisi genangan/banjir dengan jelas.', 422, $previewData);
        }

        $analysis = $visionResult['data'];
        $estimate = $analysis['estimated_cm'] ?? null;
        $canMeasure = ($analysis['can_measure'] ?? false) === true
            && is_numeric($estimate)
            && (float) $estimate > 0
            && (float) $estimate <= 2000;

        if (! $canMeasure) {
            $summary = trim(strip_tags((string) ($analysis['summary'] ?? 'Genangan air tidak terlihat jelas pada foto.')));

            return $this->analysisFailure($request, 'Belum bisa mendeteksi banjir dari foto ini. '.$summary, 422, $previewData);
        }

        $waterLevelCm = round((float) $estimate, 2);
        $confidence = in_array($analysis['confidence'] ?? '', ['Tinggi', 'Sedang', 'Rendah'], true)
            ? $analysis['confidence']
            : 'Sedang';
        $reference = mb_substr(trim(strip_tags((string) ($analysis['reference_description'] ?? 'Objek sekitar genangan'))), 0, 255);
        $waterCondition = mb_substr(trim(strip_tags((string) ($analysis['water_condition'] ?? 'Genangan air terlihat menutupi permukaan area sekitar.'))), 0, 240);
        $summary = mb_substr(trim(strip_tags((string) ($analysis['summary'] ?? 'Perkiraan tinggi banjir dihitung dari objek visual di foto.'))), 0, 500);
        $risks = collect(is_array($analysis['risks'] ?? null) ? $analysis['risks'] : [])
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn ($item) => mb_substr(strip_tags(trim($item)), 0, 180))
            ->take(3)
            ->values()
            ->all();

        $levelCategory = self::classifyLevel($waterLevelCm);

        $saved = false;
        $saveFailed = false;
        $reportId = null;
        $measuredAt = now();

        if ($canSaveReport) {
            $photoPath = null;
            try {
                $photoPath = $data['photo']->store('water-level-reports', 'local');
                $reportId = DB::table('water_level_reports')->insertGetId([
                    'user_id' => auth()->id(),
                    'disaster_id' => null,
                    'location_name' => null,
                    'water_level_cm' => $waterLevelCm,
                    'latitude' => null,
                    'longitude' => null,
                    'notes' => $waterCondition,
                    'photo_path' => $photoPath,
                    'photo_mime_type' => $data['photo']->getMimeType(),
                    'measurement_confidence' => $confidence,
                    'measurement_reference' => $reference,
                    // Use 'Disetujui' to satisfy the DB check constraint while skipping manual verification.
                    'verification_status' => 'Disetujui',
                    'measured_at' => $measuredAt,
                    'created_at' => $measuredAt,
                    'updated_at' => $measuredAt,
                ]);
                $saved = true;

                $ownIds = array_map('intval', $request->session()->get('own_water_level_report_ids', []));
                $ownIds[] = (int) $reportId;
                $request->session()->put('own_water_level_report_ids', array_slice(array_values(array_unique($ownIds)), -20));
            } catch (Throwable $exception) {
                $saveFailed = true;
                if ($photoPath) {
                    Storage::disk('local')->delete($photoPath);
                }
                Log::error('SIGANA water-level analysis succeeded but report could not be saved.', ['exception' => $exception]);
            }
        }

        $measuredAtLabel = $measuredAt->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H.i').' WIB';

        $waterEstimate = [
            'id' => $reportId,
            'water_level_cm' => $waterLevelCm,
            'confidence' => $confidence,
            'reference' => $reference,
            'water_condition' => $waterCondition,
            'risks' => $risks,
            'summary' => $summary,
            'measured_at_label' => $measuredAtLabel,
            'level_category' => $levelCategory,
        ];

        $message = $saved
            ? 'Analisis selesai dan otomatis tersimpan ke riwayat admin.'
            : ($saveFailed
                ? 'Analisis selesai, tetapi gagal menyimpan ke riwayat database.'
                : 'Analisis selesai (tabel riwayat belum siap).');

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

    private function analysisFailure(Request $request, string $message, int $status, string $previewData)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $message], $status);
        }

        return $this->page([
            'previewData' => $previewData,
            'analysisError' => $message,
        ]);
    }

    public function photo(Request $request, int $id)
    {
        abort_unless(Schema::hasTable('water_level_reports'), 404);
        abort_unless(
            Schema::hasColumn('water_level_reports', 'photo_path')
            && Schema::hasColumn('water_level_reports', 'photo_mime_type'),
            404
        );

        $report = DB::table('water_level_reports')->where('id', $id)->first([
            'user_id', 'photo_path', 'photo_mime_type',
        ]);
        abort_unless($report && $report->photo_path, 404);

        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
        $isOwner = auth()->check() && $report->user_id !== null && (int) auth()->id() === (int) $report->user_id;
        $isSessionOwner = in_array($id, array_map('intval', $request->session()->get('own_water_level_report_ids', [])), true);
        abort_unless($isAdmin || $isOwner || $isSessionOwner, 404);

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

        return view('water-level.index', array_merge([
            'hasTable' => $hasTable,
            'hasPhotoColumns' => $hasPhotoColumns,
        ], $state));
    }
}
