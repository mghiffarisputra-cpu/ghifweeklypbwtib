<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrasi_menambahkan_kolom_role_dengan_default_user(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'role'));

        $user = User::factory()->create();

        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_tamu_diarahkan_ke_login_backend_saat_mengakses_backend(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('mahasiswa'))->assertRedirect(route('admin.login'));
        $this->get(route('mahasiswa.tambah'))->assertRedirect(route('admin.login'));
        $this->post(route('mahasiswa.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_user_biasa_tidak_boleh_mengakses_backend(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('mahasiswa'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('mahasiswa.store'), [])
            ->assertForbidden();
    }

    public function test_admin_dapat_mengakses_backend(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('mahasiswa'));

        $this->actingAs($admin)
            ->get(route('mahasiswa'))
            ->assertOk()
            ->assertSee('Data Mahasiswa');

        $this->actingAs($admin)
            ->get(route('mahasiswa.tambah'))
            ->assertOk()
            ->assertSee('Tambah Mahasiswa');
    }

    public function test_halaman_frontend_dapat_diakses_tanpa_login(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('profile'))->assertOk();
        $this->get(route('berita'))->assertOk();
    }

    public function test_halaman_login_frontend_dan_backend_terpisah(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login Pengguna')
            ->assertDontSee('Login Admin');

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Backend')
            ->assertDontSee('Login Pengguna', false);
    }

    public function test_user_biasa_login_di_frontend_dan_diarahkan_ke_home(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->post(route('login.process'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_tidak_bisa_login_di_halaman_login_frontend(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->from(route('login'))->post(route('login.process'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_login_di_backend_dan_diarahkan_ke_backend(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->post(route('admin.login.process'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_biasa_tidak_bisa_login_di_halaman_login_backend(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.process'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->from(route('login'))->post(route('login.process'), [
            'email' => $user->email,
            'password' => 'password-salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_yang_sudah_login_diarahkan_sesuai_role_saat_membuka_halaman_login(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('home'));

        $this->actingAs($user)
            ->get(route('admin.login'))
            ->assertRedirect(route('home'));
    }

    public function test_admin_logout_diarahkan_ke_login_backend(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_user_logout_diarahkan_ke_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
