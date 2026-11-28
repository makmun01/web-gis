<?php

namespace Tests\Feature;

use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_1_admin_can_login_with_username_or_email(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'AdminJumiang123!',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        $this->post('/admin/login', [
            'login' => $admin->email,
            'password' => 'AdminJumiang123!',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_2_pengelola_can_login_with_username_and_redirects_to_dashboard(): void
    {
        $pengelola = User::where('username', 'pengelola')->firstOrFail();

        $this->post('/admin/login', [
            'login' => 'pengelola',
            'password' => 'PengelolaJumiang123!',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($pengelola);
    }

    public function test_3_login_with_wrong_password_fails_and_rate_limiter_triggers(): void
    {
        $key = 'admin|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'login' => 'admin',
                'password' => 'salah-terus',
            ])->assertSessionHas('error');
            $this->assertGuest();
        }

        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'AdminJumiang123!',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
        RateLimiter::clear($key);
    }

    public function test_4_logout_clears_session_and_blocks_dashboard(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_5_admin_can_access_dashboard_all_modules_and_reset_user_password(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/kategori')->assertStatus(200);
        $this->get('/admin/lokasi')->assertStatus(200);
        $this->get('/admin/fasilitas')->assertStatus(200);
        $this->get('/admin/umkm')->assertStatus(200);
        $this->get('/admin/berita')->assertStatus(200);

        $this->post('/admin/users/'.$pengelola->id.'/reset-password', [
            'new_password' => 'BaruReset123!',
            'new_password_confirmation' => 'BaruReset123!',
        ])->assertRedirect('/admin/users/'.$pengelola->id.'/edit');

        $pengelola->refresh();
        $this->assertTrue(Hash::check('BaruReset123!', $pengelola->password));
    }

    public function test_6_pengelola_only_accesses_permitted_features_and_is_forbidden_from_admin_routes(): void
    {
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();
        $lokasi = Lokasi::firstOrFail();
        $umkm = Umkm::firstOrFail();

        $this->actingAs($pengelola);

        // Permitted for Pengelola
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/lokasi')->assertStatus(200);
        $this->get('/admin/lokasi/create')->assertStatus(200);
        $this->get('/admin/lokasi/'.$lokasi->id.'/edit')->assertStatus(200);
        $this->get('/admin/fasilitas')->assertStatus(200);
        $this->get('/admin/fasilitas/create')->assertStatus(200);
        $this->get('/admin/umkm')->assertStatus(200);
        $this->get('/admin/umkm/'.$umkm->id)->assertStatus(200);

        // Forbidden for Pengelola (Admin-only)
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/users/create')->assertStatus(403);
        $this->get('/admin/kategori')->assertStatus(403);
        $this->get('/admin/berita')->assertStatus(403);
        $this->get('/admin/umkm/create')->assertStatus(403);
        $this->get('/admin/umkm/'.$umkm->id.'/edit')->assertStatus(403);
        $this->delete('/admin/umkm/'.$umkm->id)->assertStatus(403);
        $this->delete('/admin/lokasi/'.$lokasi->id)->assertStatus(403);
    }

    public function test_7_wisatawan_can_browse_public_website_without_and_with_login(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/peta')->assertStatus(200);
        $this->get('/lokasi')->assertStatus(200);
        $this->get('/fasilitas')->assertStatus(200);
        $this->get('/umkm')->assertStatus(200);
        $this->get('/berita')->assertStatus(200);

        $wisatawan = User::where('role', User::ROLE_WISATAWAN)->firstOrFail();
        $this->post('/admin/login', [
            'login' => $wisatawan->username,
            'password' => 'WisatawanJumiang123!',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($wisatawan);
        $this->get('/peta')->assertStatus(200);
    }

    public function test_8_wisatawan_cannot_access_admin_dashboard_or_panel(): void
    {
        $wisatawan = User::where('role', User::ROLE_WISATAWAN)->firstOrFail();
        $this->actingAs($wisatawan);

        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/admin/lokasi')->assertStatus(403);
        $this->get('/admin/fasilitas')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
    }

    public function test_9_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/users')->assertRedirect('/admin/login');
        $this->get('/admin/kategori')->assertRedirect('/admin/login');
        $this->get('/admin/lokasi')->assertRedirect('/admin/login');
        $this->get('/admin/fasilitas')->assertRedirect('/admin/login');
        $this->get('/admin/umkm')->assertRedirect('/admin/login');
        $this->get('/admin/berita')->assertRedirect('/admin/login');
    }

    public function test_10_non_admin_user_cannot_escalate_own_role(): void
    {
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();
        $wisatawan = User::where('role', User::ROLE_WISATAWAN)->firstOrFail();

        $this->actingAs($pengelola)
            ->put('/admin/users/'.$pengelola->id, [
                'name' => $pengelola->name,
                'username' => $pengelola->username,
                'email' => $pengelola->email,
                'role' => User::ROLE_ADMIN,
                'is_active' => '1',
            ])
            ->assertStatus(403);

        $this->actingAs($wisatawan)
            ->put('/admin/users/'.$wisatawan->id, [
                'name' => $wisatawan->name,
                'username' => $wisatawan->username,
                'email' => $wisatawan->email,
                'role' => User::ROLE_ADMIN,
                'is_active' => '1',
            ])
            ->assertStatus(403);

        $pengelola->refresh();
        $wisatawan->refresh();
        $this->assertSame(User::ROLE_PENGELOLA, $pengelola->role);
        $this->assertSame(User::ROLE_WISATAWAN, $wisatawan->role);
    }
}
