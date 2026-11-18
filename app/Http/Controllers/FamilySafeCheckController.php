<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FamilySafeCheckController extends Controller
{
    public function index()
    {
        $hasTable = Schema::hasTable('family_safe_checks');
        $hasShareExpiry = $hasTable && Schema::hasColumn('family_safe_checks', 'share_expires_at');
        $check = $hasTable
            ? DB::table('family_safe_checks')->where('user_id', auth()->id())->first()
            : null;

        $disastersQuery = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('d.verification_status', 'Disetujui');
        DisasterCategoryScope::apply($disastersQuery, 'c.name');
        $disasters = $disastersQuery
            ->orderByDesc('d.occurred_at')
            ->limit(50)
            ->get(['d.id', 'd.title', 'd.location', 'c.name as category']);

        return view('family-safe-check.index', compact('check', 'disasters', 'hasTable', 'hasShareExpiry'));
    }

    public function store(Request $request)
    {
        if (! Schema::hasTable('family_safe_checks')) {
            return back()->with('setup_required', true);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['aman', 'butuh_bantuan'])],
            'disaster_id' => ['nullable', 'integer'],
            'message' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
        ]);

        if (! empty($data['disaster_id'])) {
            $disasterQuery = DB::table('disasters as d')
                ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
                ->where('d.id', $data['disaster_id'])
                ->where('d.verification_status', 'Disetujui');
            DisasterCategoryScope::apply($disasterQuery, 'c.name');
            if (! $disasterQuery->exists()) {
                return back()->withErrors(['disaster_id' => 'Pilih kejadian banjir atau gempa yang sudah diverifikasi.'])->withInput();
            }
        }

        $token = Str::random(64);
        $now = now();
        $record = [
            'user_id' => auth()->id(),
            'disaster_id' => $data['disaster_id'] ?? null,
            'status' => $data['status'],
            'message' => trim($data['message'] ?? '') ?: null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'share_token_hash' => hash('sha256', $token),
            'checked_at' => $now,
            'updated_at' => $now,
        ];

        if (Schema::hasColumn('family_safe_checks', 'share_expires_at')) {
            $record['share_expires_at'] = $now->copy()->addDay();
        }

        DB::table('family_safe_checks')->updateOrInsert(
            ['user_id' => auth()->id()],
            $record + ['created_at' => $now]
        );

        return redirect()->route('family-safe-check.index')
            ->with('status', 'Status terbaru berhasil disimpan. Bagikan tautan ini kepada keluarga yang perlu mengetahuinya.')
            ->with('share_url', route('family-safe-check.shared', ['token' => $token]));
    }

    public function revoke()
    {
        if (! Schema::hasTable('family_safe_checks')) {
            return back()->with('setup_required', true);
        }

        $updates = ['share_token_hash' => null, 'updated_at' => now()];
        if (Schema::hasColumn('family_safe_checks', 'share_expires_at')) {
            $updates['share_expires_at'] = null;
        }

        DB::table('family_safe_checks')->where('user_id', auth()->id())->update($updates);

        return redirect()->route('family-safe-check.index')->with('status', 'Tautan keluarga sudah dinonaktifkan.');
    }

    public function shared(string $token)
    {
        $unavailable = fn () => response()
            ->view('family-safe-check.unavailable', [], 404)
            ->header('Cache-Control', 'no-store, private')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');

        if (! Schema::hasTable('family_safe_checks') || preg_match('/^[A-Za-z0-9]{64}$/', $token) !== 1) {
            return $unavailable();
        }

        $query = DB::table('family_safe_checks as f')
            ->join('users as u', 'u.id', '=', 'f.user_id')
            ->leftJoin('disasters as d', 'd.id', '=', 'f.disaster_id')
            ->leftJoin('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('f.share_token_hash', hash('sha256', $token));

        if (Schema::hasColumn('family_safe_checks', 'share_expires_at')) {
            $query->where('f.share_expires_at', '>', now());
        }

        $columns = [
            'u.name', 'f.status', 'f.message', 'f.latitude', 'f.longitude', 'f.checked_at',
            'd.title as disaster_title', 'd.location as disaster_location', 'c.name as disaster_category',
        ];
        $columns[] = Schema::hasColumn('family_safe_checks', 'share_expires_at')
            ? 'f.share_expires_at'
            : DB::raw('NULL as share_expires_at');

        $check = $query->first($columns);

        if (! $check) {
            return $unavailable();
        }

        return response()
            ->view('family-safe-check.shared', compact('check'))
            ->header('Cache-Control', 'no-store, private')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}
