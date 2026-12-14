<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => DB::table('users')->count(),
            'disasters' => DisasterCategoryScope::apply(DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id'), 'c.name')->count(),
            'pending_reports' => DisasterCategoryScope::apply(DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id'), 'c.name')->where('d.verification_status', 'Menunggu')->count(),
            'categories' => DisasterCategoryScope::query()->count(),
        ];

        $categories = DisasterCategoryScope::query()->orderBy('name')->get();
        $disastersQuery = DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id');
        DisasterCategoryScope::apply($disastersQuery, 'c.name');
        $disasters = $disastersQuery
            ->select('d.*', 'c.name as category_name')
            ->orderByRaw("CASE d.verification_status WHEN 'Menunggu' THEN 0 WHEN 'Ditolak' THEN 1 ELSE 2 END")
            ->orderByDesc('d.created_at')
            ->simplePaginate(10, ['d.*', 'c.name as category_name'], 'disasters_page')
            ->withQueryString();
        $tipsQuery = DB::table('mitigations as m')->leftJoin('disaster_categories as c', 'c.id', '=', 'm.category_id');
        $tipsQuery->where(function ($query) {
            $query->whereNull('m.category_id')
                ->orWhere(function ($focusedCategories) {
                    DisasterCategoryScope::apply($focusedCategories, 'c.name');
                });
        });
        $tips = $tipsQuery
            ->select('m.*', 'c.name as category_name')->orderBy('m.phase')->orderByDesc('m.id')
            ->simplePaginate(10, ['m.*', 'c.name as category_name'], 'tips_page')
            ->withQueryString();
        $contacts = DB::table('emergency_contacts')->orderBy('name')->simplePaginate(10, ['*'], 'contacts_page')->withQueryString();
        $information = DB::table('general_information')->orderByDesc('published_at')->orderByDesc('id')->simplePaginate(10, ['*'], 'information_page')->withQueryString();
        $users = DB::table('users')->select('id', 'name', 'email', 'role', 'created_at')->orderByDesc('id')->simplePaginate(10, ['id', 'name', 'email', 'role', 'created_at'], 'users_page')->withQueryString();
        $notifications = DB::table('notifications')->orderByDesc('created_at')->simplePaginate(10, ['*'], 'notifications_page')->withQueryString();
        $hasEvacuationPoints = Schema::hasTable('evacuation_points')
            && Schema::hasColumn('evacuation_points', 'disaster_id');
        $evacuationPoints = $hasEvacuationPoints
            ? DB::table('evacuation_points as ep')
                ->leftJoin('disasters as d', 'd.id', '=', 'ep.disaster_id')
                ->leftJoin('disaster_categories as c', 'c.id', '=', 'd.category_id')
                ->orderBy('ep.name')
                ->simplePaginate(10, ['ep.*', 'd.title as disaster_title', 'd.location as disaster_location', 'c.name as disaster_category'], 'evacuation_page')
                ->withQueryString()
            : collect();

        $evacuationDisastersQuery = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('d.verification_status', 'Disetujui')
            ->whereNotNull('d.latitude')
            ->whereNotNull('d.longitude');
        DisasterCategoryScope::apply($evacuationDisastersQuery, 'c.name');
        $evacuationDisasters = $evacuationDisastersQuery
            ->orderByDesc('d.occurred_at')
            ->get(['d.id', 'd.title', 'd.location', 'c.name as category']);

        $hasWaterLevelReports = Schema::hasTable('water_level_reports');
        $waterLevelReports = $hasWaterLevelReports
            ? DB::table('water_level_reports as w')
                ->leftJoin('users as u', 'u.id', '=', 'w.user_id')
                ->leftJoin('disasters as d', 'd.id', '=', 'w.disaster_id')
                ->orderByDesc('w.measured_at')
                ->orderByDesc('w.id')
                ->simplePaginate(10, ['w.*', 'u.name as reporter_name', 'd.title as disaster_title'], 'water_reports_page')
                ->withQueryString()
            : collect();
        $waterLevelStats = $hasWaterLevelReports
            ? [
                'total' => DB::table('water_level_reports')->count(),
                'last_24h' => DB::table('water_level_reports')->where('measured_at', '>=', now()->subHours(24))->count(),
                'max_cm_24h' => DB::table('water_level_reports')->where('measured_at', '>=', now()->subHours(24))->max('water_level_cm'),
            ]
            : ['total' => 0, 'last_24h' => 0, 'max_cm_24h' => null];

        return view('admin.manage', compact('stats', 'categories', 'disasters', 'tips', 'contacts', 'information', 'users', 'notifications', 'evacuationPoints', 'hasEvacuationPoints', 'evacuationDisasters', 'hasWaterLevelReports', 'waterLevelReports', 'waterLevelStats'));
    }

    public function storeDisaster(Request $request)
    {
        $data = $this->validateDisaster($request);
        $data['occurred_at'] = Carbon::parse($data['occurred_at'], 'Asia/Jakarta')->utc();
        $data['photo'] = $request->file('photo')->store('disasters', 'public');
        $data['verification_status'] = 'Disetujui';
        $data['created_at'] = $data['updated_at'] = now();
        $data['approved_at'] = now();

        $disasterId = DB::table('disasters')->insertGetId($data);
        $categoryName = DB::table('disaster_categories')->where('id', $data['category_id'])->value('name') ?: 'Bencana';

        $notification = [
            'user_id' => null,
            'title' => 'Laporan bencana baru',
            'message' => $categoryName.' dilaporkan di '.$data['location'].'.',
            'type' => 'Laporan',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('notifications', 'disaster_id')) {
            $notification['disaster_id'] = $disasterId;
        }
        DB::table('notifications')->insert($notification);

        return $this->back('Berita bencana berhasil ditambahkan.', 'bencana-admin');
    }

    public function updateDisaster(Request $request, int $id)
    {
        abort_unless($this->focusedDisasterExists($id), 404);
        $data = $this->validateDisaster($request, false);
        $data['occurred_at'] = Carbon::parse($data['occurred_at'], 'Asia/Jakarta')->utc();
        $data['updated_at'] = now();
        if ($request->hasFile('photo')) {
            $old = DB::table('disasters')->where('id', $id)->value('photo');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $data['photo'] = $request->file('photo')->store('disasters', 'public');
        }
        abort_unless(DB::table('disasters')->where('id', $id)->exists(), 404);
        DB::table('disasters')->where('id', $id)->update($data);

        return $this->back('Berita bencana berhasil diperbarui.', 'bencana-admin');
    }

    public function destroyDisaster(int $id)
    {
        abort_unless($this->focusedDisasterExists($id), 404);
        $photo = DB::table('disasters')->where('id', $id)->value('photo');
        abort_unless(DB::table('disasters')->where('id', $id)->exists(), 404);
        DB::table('disasters')->where('id', $id)->delete();
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return $this->back('Berita bencana berhasil dihapus.', 'bencana-admin');
    }

    private function validateDisaster(Request $request, bool $photoRequired = true): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:disaster_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'occurred_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['Dilaporkan', 'Dipantau', 'Aktif', 'Selesai'])],
            'description' => ['required', 'string', 'max:10000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        abort_unless(
            DisasterCategoryScope::query()->where('id', $data['category_id'])->exists(),
            422,
            'Panel SIGANA saat ini hanya menerima kategori Banjir dan Gempa.'
        );

        return $data;
    }

    public function verifyDisaster(Request $request, int $id)
    {
        $data = $request->validate([
            'verification_status' => ['required', Rule::in(['Disetujui', 'Ditolak'])],
            'latitude' => [$request->input('verification_status') === 'Disetujui' ? 'required' : 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => [$request->input('verification_status') === 'Disetujui' ? 'required' : 'nullable', 'numeric', 'between:-180,180'],
        ]);

        $disaster = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('d.id', $id)
            ->where(function ($query) {
                DisasterCategoryScope::apply($query, 'c.name');
            })
            ->select('d.id', 'd.title', 'd.location', 'd.verification_status', 'd.approved_at', 'c.name as category')
            ->first();
        abort_unless($disaster, 404);

        $updates = [
            'verification_status' => $data['verification_status'],
            'updated_at' => now(),
        ];

        // Simpan titik yang dipilih admin agar dashboard dapat menampilkan marker.
        if ($data['verification_status'] === 'Disetujui') {
            $updates['latitude'] = $data['latitude'];
            $updates['longitude'] = $data['longitude'];

            if ($disaster->verification_status !== 'Disetujui' || ! $disaster->approved_at) {
                $updates['approved_at'] = now();
            }
        }

        DB::table('disasters')->where('id', $id)->update($updates);

        if ($data['verification_status'] === 'Disetujui' && $disaster->verification_status !== 'Disetujui') {
            $notification = [
                'user_id' => null,
                'title' => 'Laporan bencana diverifikasi',
                'message' => $disaster->category.' dilaporkan di '.$disaster->location.'.',
                'type' => 'Laporan',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('notifications', 'disaster_id')) {
                $notification['disaster_id'] = $disaster->id;
            }
            DB::table('notifications')->insert($notification);
        }

        $message = $data['verification_status'] === 'Disetujui'
            ? 'Laporan disetujui dan sekarang tampil kepada pengguna.'
            : 'Laporan ditolak dan tidak ditampilkan kepada pengguna.';

        return $this->back($message, 'bencana-admin');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:disaster_categories,name'], 'description' => ['nullable', 'string', 'max:2000']]);
        $this->ensureFocusedCategoryName($data['name']);
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('disaster_categories')->insert($data);

        return $this->back('Kategori berhasil ditambahkan.', 'kategori-admin');
    }

    public function updateCategory(Request $request, int $id)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('disaster_categories', 'name')->ignore($id)], 'description' => ['nullable', 'string', 'max:2000']]);
        abort_unless(DisasterCategoryScope::query()->where('id', $id)->exists(), 404);
        $this->ensureFocusedCategoryName($data['name']);
        $data['updated_at'] = now();
        DB::table('disaster_categories')->where('id', $id)->update($data);

        return $this->back('Kategori berhasil diperbarui.', 'kategori-admin');
    }

    public function destroyCategory(int $id)
    {
        abort_unless(DisasterCategoryScope::query()->where('id', $id)->exists(), 404);
        if (DB::table('disasters')->where('category_id', $id)->exists() || DB::table('mitigations')->where('category_id', $id)->exists()) {
            return $this->back('Kategori masih dipakai oleh berita atau tips, jadi tidak dapat dihapus.', 'kategori-admin');
        }
        DB::table('disaster_categories')->where('id', $id)->delete();

        return $this->back('Kategori berhasil dihapus.', 'kategori-admin');
    }

    public function storeTip(Request $request)
    {
        $data = $this->validateTip($request);
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('mitigations')->insert($data);

        return $this->back('Tips keselamatan berhasil ditambahkan.', 'tips-admin');
    }

    public function updateTip(Request $request, int $id)
    {
        $data = $this->validateTip($request);
        abort_unless($this->focusedTipExists($id), 404);
        $data['updated_at'] = now();
        DB::table('mitigations')->where('id', $id)->update($data);

        return $this->back('Tips keselamatan berhasil diperbarui.', 'tips-admin');
    }

    private function validateTip(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:disaster_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'phase' => ['required', Rule::in(['Sebelum', 'Saat', 'Sesudah'])],
            'content' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        if (! empty($data['category_id'])) {
            abort_unless(
                DisasterCategoryScope::query()->where('id', $data['category_id'])->exists(),
                422,
                'Tips hanya dapat dihubungkan ke kategori Banjir atau Gempa.'
            );
        }

        return $data;
    }

    private function focusedDisasterExists(int $id): bool
    {
        $query = DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id')->where('d.id', $id);
        DisasterCategoryScope::apply($query, 'c.name');

        return $query->exists();
    }

    private function focusedTipExists(int $id): bool
    {
        $query = DB::table('mitigations as m')
            ->leftJoin('disaster_categories as c', 'c.id', '=', 'm.category_id')
            ->where('m.id', $id)
            ->where(function ($scope) {
                $scope->whereNull('m.category_id')
                    ->orWhere(function ($focusedCategories) {
                        DisasterCategoryScope::apply($focusedCategories, 'c.name');
                    });
            });

        return $query->exists();
    }

    private function ensureFocusedCategoryName(string $name): void
    {
        $normalized = mb_strtolower(trim($name));
        abort_unless($normalized === 'banjir' || str_starts_with($normalized, 'gempa'), 422,
            'Kategori yang tersedia hanya Banjir dan Gempa.');
    }

    public function destroyTip(int $id)
    {
        abort_unless($this->focusedTipExists($id), 404);
        DB::table('mitigations')->where('id', $id)->delete();

        return $this->back('Tips keselamatan berhasil dihapus.', 'tips-admin');
    }

    public function storeContact(Request $request)
    {
        $data = $this->validateContact($request);
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('emergency_contacts')->insert($data);

        return $this->back('Nomor darurat berhasil ditambahkan.', 'kontak-admin');
    }

    public function updateContact(Request $request, int $id)
    {
        $data = $this->validateContact($request);
        abort_unless(DB::table('emergency_contacts')->where('id', $id)->exists(), 404);
        $data['updated_at'] = now();
        DB::table('emergency_contacts')->where('id', $id)->update($data);

        return $this->back('Nomor darurat berhasil diperbarui.', 'kontak-admin');
    }

    private function validateContact(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'agency' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    public function destroyContact(int $id)
    {
        DB::table('emergency_contacts')->where('id', $id)->delete();

        return $this->back('Nomor darurat berhasil dihapus.', 'kontak-admin');
    }

    public function storeInformation(Request $request)
    {
        $data = $this->validateInformation($request);
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('general_information')->insert($data);

        return $this->back('Informasi umum berhasil ditambahkan.', 'informasi-admin');
    }

    public function updateInformation(Request $request, int $id)
    {
        $data = $this->validateInformation($request);
        abort_unless(DB::table('general_information')->where('id', $id)->exists(), 404);
        $data['updated_at'] = now();
        DB::table('general_information')->where('id', $id)->update($data);

        return $this->back('Informasi umum berhasil diperbarui.', 'informasi-admin');
    }

    private function validateInformation(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:20000'],
            'image' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ]);
        if (! empty($data['published_at'])) {
            $data['published_at'] = Carbon::parse($data['published_at'], 'Asia/Jakarta')->utc();
        }

        return $data;
    }

    public function destroyInformation(int $id)
    {
        DB::table('general_information')->where('id', $id)->delete();

        return $this->back('Informasi umum berhasil dihapus.', 'informasi-admin');
    }

    public function updateUserRole(Request $request, int $id)
    {
        abort_if((int) $request->user()->id === $id, 422, 'Role akun yang sedang digunakan tidak dapat diubah dari sini.');
        $data = $request->validate(['role' => ['required', Rule::in(['user', 'admin'])]]);
        abort_unless(DB::table('users')->where('id', $id)->exists(), 404);
        DB::table('users')->where('id', $id)->update(['role' => $data['role'], 'update_at' => now()]);

        return $this->back('Role pengguna berhasil diperbarui.', 'pengguna-admin');
    }

    public function destroyUser(Request $request, int $id)
    {
        abort_if((int) $request->user()->id === $id, 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        $target = DB::table('users')->where('id', $id)->first(['id', 'role']);
        abort_unless($target, 404);
        abort_if($target->role === 'admin', 422, 'Akun admin tidak dapat dihapus dari panel ini.');

        DB::table('users')->where('id', $id)->delete();

        return $this->back('Akun pengguna berhasil dihapus.', 'pengguna-admin');
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:255'], 'message' => ['required', 'string', 'max:5000'], 'type' => ['required', 'string', 'max:50']]);
        $data['user_id'] = null;
        $data['is_read'] = false;
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('notifications')->insert($data);

        return $this->back('Pengumuman dikirim ke notifikasi seluruh pengguna.', 'pengumuman-admin');
    }

    public function destroyNotification(int $id)
    {
        DB::table('notifications')->where('id', $id)->delete();

        return $this->back('Notifikasi berhasil dihapus.', 'pengumuman-admin');
    }

    public function storeEvacuationPoint(Request $request)
    {
        abort_unless(
            Schema::hasTable('evacuation_points') && Schema::hasColumn('evacuation_points', 'disaster_id'),
            503,
            'Tabel titik evakuasi belum siap.'
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:255'],
            'disaster_id' => ['required', 'integer'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:2000000'],
            'source' => ['required', 'string', 'max:255'],
            'verified_at' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $disasterQuery = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('d.id', $data['disaster_id'])
            ->where('d.verification_status', 'Disetujui')
            ->whereNotNull('d.latitude')
            ->whereNotNull('d.longitude');
        DisasterCategoryScope::apply($disasterQuery, 'c.name');
        $disaster = $disasterQuery->first(['d.id', 'c.name as category']);
        if (! $disaster) {
            return back()->withErrors(['disaster_id' => 'Pilih kejadian banjir/gempa terverifikasi yang memiliki koordinat.'])->withInput();
        }

        $data['hazard_type'] = str_contains(strtolower($disaster->category), 'gempa') ? 'gempa' : 'banjir';
        $data['is_active'] = true;
        $data['created_at'] = $data['updated_at'] = now();
        DB::table('evacuation_points')->insert($data);

        return $this->back('Titik evakuasi ditambahkan dan aktif untuk rekomendasi rute.', 'evakuasi-admin');
    }

    public function updateEvacuationPoint(Request $request, int $id)
    {
        abort_unless(
            Schema::hasTable('evacuation_points') && Schema::hasColumn('evacuation_points', 'disaster_id'),
            503,
            'Tabel titik evakuasi belum siap.'
        );

        abort_unless(DB::table('evacuation_points')->where('id', $id)->exists(), 404);

        $data = $request->validate([
            'disaster_id' => ['required', 'integer'],
        ]);

        $disasterQuery = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
            ->where('d.id', $data['disaster_id'])
            ->where('d.verification_status', 'Disetujui')
            ->whereNotNull('d.latitude')
            ->whereNotNull('d.longitude');
        DisasterCategoryScope::apply($disasterQuery, 'c.name');
        $disaster = $disasterQuery->first(['d.id', 'c.name as category']);

        if (! $disaster) {
            return back()->withErrors(['disaster_id' => 'Pilih kejadian banjir/gempa terverifikasi yang memiliki koordinat.'])->withInput();
        }

        DB::table('evacuation_points')->where('id', $id)->update([
            'disaster_id' => $disaster->id,
            'hazard_type' => str_contains(strtolower($disaster->category), 'gempa') ? 'gempa' : 'banjir',
            'updated_at' => now(),
        ]);

        return $this->back('Titik evakuasi berhasil dikaitkan dengan kejadian yang dipilih.', 'evakuasi-admin');
    }

    public function destroyEvacuationPoint(int $id)
    {
        DB::table('evacuation_points')->where('id', $id)->delete();

        return $this->back('Titik evakuasi dihapus dari rekomendasi.', 'evakuasi-admin');
    }

    public function destroyWaterLevelReport(int $id)
    {
        abort_unless(Schema::hasTable('water_level_reports'), 404);

        $columns = ['id'];
        if (Schema::hasColumn('water_level_reports', 'photo_path')) {
            $columns[] = 'photo_path';
        }

        $report = DB::table('water_level_reports')->where('id', $id)->first($columns);
        abort_unless($report, 404);

        DB::table('water_level_reports')->where('id', $id)->delete();

        if (! empty($report->photo_path)) {
            Storage::disk('local')->delete($report->photo_path);
        }

        return $this->back('Data pengukuran air berhasil dihapus.', 'pantau-air-admin');
    }

    private function back(string $message, string $anchor)
    {
        return redirect()->to(route('admin.manage').'#'.$anchor, 303)->with('status', $message);
    }
}
