<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WargaCareFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Pengaturan::getSettings();
    }

    public function test_admin_can_login_with_no_hp(): void
    {
        $admin = User::create([
            'name' => 'Admin RT',
            'no_hp' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $response = $this->post('/login', [
            'no_hp' => '081234567890',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_pending_warga_cannot_login(): void
    {
        User::create([
            'name' => 'Warga Pending',
            'no_hp' => '081299998888',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
            'status_akun' => 'pending',
        ]);

        $response = $this->post('/login', [
            'no_hp' => '081299998888',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('no_hp');
        $this->assertGuest();
    }

    public function test_warga_can_register_mandiri_as_pending(): void
    {
        $response = $this->post('/register', [
            'name' => 'Warga Baru',
            'no_hp' => '081277776666',
            'blok_rumah' => 'Blok E1 No. 01',
            'lebar_rumah' => 7,
            'jumlah_anggota_keluarga' => 4,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'no_hp' => '081277776666',
            'status_akun' => 'pending',
            'role' => 'masyarakat',
        ]);
    }

    public function test_admin_can_generate_tagihan_massal_with_formula(): void
    {
        $admin = User::create([
            'name' => 'Admin RT',
            'no_hp' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $warga = User::create([
            'name' => 'Budi Santoso',
            'no_hp' => '081211112222',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
            'blok_rumah' => 'Blok A1 No. 5',
            'lebar_rumah' => 6.0,
            'jumlah_anggota_keluarga' => 3,
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->post('/admin/tagihan/generate-massal', [
            'bulan' => 11,
            'tahun' => 2026,
        ]);

        $response->assertRedirect();

        // Rumus: (6 * 5000) + (3 * 3000) + 10000 = 30000 + 9000 + 10000 = 49000
        $this->assertDatabaseHas('tagihans', [
            'user_id' => $warga->id,
            'bulan' => 11,
            'tahun' => 2026,
            'total_tagihan' => 49000.00,
            'status' => 'belum_bayar',
        ]);
    }

    public function test_admin_can_delete_warga(): void
    {
        $admin = User::create([
            'name' => 'Admin RT',
            'no_hp' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $warga = User::create([
            'name' => 'Warga Dihapus',
            'no_hp' => '081200001111',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
            'blok_rumah' => 'Blok Z1 No. 99',
            'lebar_rumah' => 5.0,
            'jumlah_anggota_keluarga' => 2,
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->delete("/admin/warga/{$warga->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $warga->id]);
    }
}
