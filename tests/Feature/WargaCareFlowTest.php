<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\Tagihan;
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

    public function test_admin_can_generate_and_update_water_meter_bill(): void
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
            'status_akun' => 'aktif',
        ]);

        // 1. Generate tagihan air massal
        $response = $this->actingAs($admin)->post('/admin/tagihan/generate-massal', [
            'bulan' => 11,
            'tahun' => 2026,
        ]);

        $response->assertRedirect();

        $tagihan = Tagihan::where('user_id', $warga->id)->where('bulan', 11)->where('tahun', 2026)->firstOrFail();
        $this->assertEquals(0, $tagihan->meter_awal);
        $this->assertEquals(1000, $tagihan->tarif_per_m3);

        // 2. Petugas/Admin mencatat meteran air warga (meter awal 100 m3, meter akhir 115 m3 -> pemakaian 15 m3)
        $updateResponse = $this->actingAs($admin)->put("/admin/tagihan/{$tagihan->id}/meteran", [
            'meter_awal' => 100,
            'meter_akhir' => 115,
        ]);

        $updateResponse->assertRedirect();

        // 15 m3 * 1000 = 15.000
        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'meter_awal' => 100,
            'meter_akhir' => 115,
            'jumlah_pemakaian' => 15,
            'tarif_per_m3' => 1000,
            'total_tagihan' => 15000,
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
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->delete("/admin/warga/{$warga->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $warga->id]);
    }
}
