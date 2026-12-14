<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiganaCoreFixesTest extends TestCase
{
    use RefreshDatabase;

    private function seedFloodCategory(): int
    {
        return DB::table('disaster_categories')->insertGetId([
            'name' => 'Banjir',
            'description' => 'Kategori banjir',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_default_user_role_is_user(): void
    {
        $user = User::create([
            'name' => 'Warga Uji',
            'email' => 'warga@example.com',
            'password' => 'password123',
        ]);

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_marking_global_notification_read_only_affects_current_user(): void
    {
        $userA = User::create([
            'name' => 'User A',
            'email' => 'a@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);
        $userB = User::create([
            'name' => 'User B',
            'email' => 'b@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $notificationId = DB::table('notifications')->insertGetId([
            'user_id' => null,
            'title' => 'Pengumuman Global',
            'message' => 'Siaga banjir wilayah sungai.',
            'type' => 'Informasi',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($userA)
            ->postJson(route('notifications.read', $notificationId))
            ->assertOk();

        // Global notification row itself must remain unread for other users.
        $this->assertFalse((bool) DB::table('notifications')->where('id', $notificationId)->value('is_read'));

        // User A sees 0 unread notifications.
        $this->actingAs($userA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifications', 0);

        // User B still sees 1 unread notification.
        $this->actingAs($userB)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifications', 1);
    }

    public function test_notification_open_uses_direct_disaster_id(): void
    {
        $categoryId = $this->seedFloodCategory();
        $disasterId = DB::table('disasters')->insertGetId([
            'category_id' => $categoryId,
            'title' => 'Banjir Sungai Utara',
            'location' => 'Kecamatan Utara',
            'occurred_at' => now(),
            'status' => 'Aktif',
            'verification_status' => 'Disetujui',
            'approved_at' => now(),
            'description' => 'Keterangan uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $notificationId = DB::table('notifications')->insertGetId([
            'user_id' => null,
            'disaster_id' => $disasterId,
            'title' => 'Peringatan Khusus',
            'message' => 'Pesan dengan format bebas tanpa regex.',
            'type' => 'Laporan',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('notifications.open', $notificationId))
            ->assertRedirect(route('bencana.detail', $disasterId));
    }

    public function test_admin_store_disaster_requires_paired_coordinates_and_creates_notification(): void
    {
        Storage::fake('public');
        $categoryId = $this->seedFloodCategory();
        $admin = User::create([
            'name' => 'Admin SIGANA',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        // Unpaired latitude without longitude must fail validation.
        $this->actingAs($admin)
            ->post(route('admin.disasters.store'), [
                'category_id' => $categoryId,
                'title' => 'Banjir Uji',
                'location' => 'Padang',
                'occurred_at' => now()->format('Y-m-d\TH:i'),
                'status' => 'Aktif',
                'description' => 'Deskripsi banjir uji',
                'latitude' => -0.9471,
                'photo' => UploadedFile::fake()->image('banjir.jpg'),
            ])
            ->assertSessionHasErrors('longitude');

        // Paired coordinates succeed and create a global notification linked to the disaster.
        $this->actingAs($admin)
            ->post(route('admin.disasters.store'), [
                'category_id' => $categoryId,
                'title' => 'Banjir Uji Lengkap',
                'location' => 'Padang',
                'occurred_at' => now()->format('Y-m-d\TH:i'),
                'status' => 'Aktif',
                'description' => 'Deskripsi banjir uji',
                'latitude' => -0.9471,
                'longitude' => 100.4172,
                'photo' => UploadedFile::fake()->image('banjir2.jpg'),
            ])
            ->assertRedirect(route('admin.manage').'#bencana-admin');

        $disaster = DB::table('disasters')->where('title', 'Banjir Uji Lengkap')->first();
        $this->assertNotNull($disaster);
        $this->assertSame('Disetujui', $disaster->verification_status);

        $this->assertDatabaseHas('notifications', [
            'disaster_id' => $disaster->id,
            'type' => 'Laporan',
        ]);
    }

    public function test_guest_can_analyze_water_level_instantly_and_save_to_history_without_verification(): void
    {
        Storage::fake('local');
        config()->set('services.gemini.key', 'test-key');
        config()->set('services.gemini.model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'can_measure' => true,
                                'estimated_cm' => 62.5,
                                'confidence' => 'Tinggi',
                                'reference_description' => 'Setinggi lutut orang dewasa di genangan',
                                'water_condition' => 'Air keruh menutupi jalan warga dan halaman rumah',
                                'risks' => ['Jalan tertutup air', 'Kendaraan berisiko mogok'],
                                'summary' => 'Banjir diperkirakan setinggi 62,5 cm dan mulai menghambat akses warga.',
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson(route('water-level.store'), [
            'photo' => UploadedFile::fake()->image('banjir-ukur.jpg'),
        ]);

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'saved' => true,
                'estimate' => [
                    'water_level_cm' => 62.5,
                    'confidence' => 'Tinggi',
                    'level_category' => [
                        'label' => 'Siaga',
                        'tone' => 'alert',
                    ],
                ],
            ]);

        $report = DB::table('water_level_reports')->first();
        $this->assertNotNull($report);
        $this->assertNull($report->user_id);
        $this->assertSame('Disetujui', $report->verification_status);

        // Public page does NOT display saved history; only the admin panel monitors history.
        $this->get(route('water-level.index'))
            ->assertOk()
            ->assertDontSee('Air keruh menutupi jalan warga');

        // Same session that submitted can still access its own photo; admin can access all photos.
        $this->get(route('water-level.photo', $report->id))
            ->assertOk();

        // Admin panel can monitor guest measurements and delete them if needed.
        $admin = User::create([
            'name' => 'Admin SIGANA',
            'email' => 'admin2@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.manage'))
            ->assertOk()
            ->assertSee('Siaga')
            ->assertSee('Pengunjung');

        $this->actingAs($admin)
            ->delete(route('admin.water-level-reports.destroy', $report->id))
            ->assertRedirect(route('admin.manage').'#pantau-air-admin');

        $this->assertDatabaseMissing('water_level_reports', ['id' => $report->id]);
        Storage::disk('local')->assertMissing($report->photo_path);
    }

    public function test_api_endpoints_respond_cleanly_without_sanctum_crash(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'database' => 'connected']);

        $this->getJson('/api/user')
            ->assertStatus(501);
    }

    public function test_damage_scan_uses_gemini_vision_service(): void
    {
        config()->set('services.gemini.key', 'test-key');
        config()->set('services.gemini.model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'is_building_photo' => true,
                                'severity' => 'Ringan',
                                'summary' => 'Terlihat retak rambut pada plester dinding.',
                                'signs' => ['Retak tipis pada plester'],
                                'actions' => ['Pantau perkembangan retakan'],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $user = User::create([
            'name' => 'Pelapor',
            'email' => 'pelapor@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->post(route('damage-scan.analyze'), [
                'hazard_type' => 'Gempa Bumi',
                'photo' => UploadedFile::fake()->image('rumah.jpg'),
            ])
            ->assertOk()
            ->assertViewHas('result', fn (array $result) => $result['severity'] === 'Ringan' && $result['is_building_photo'] === true);
    }
}
