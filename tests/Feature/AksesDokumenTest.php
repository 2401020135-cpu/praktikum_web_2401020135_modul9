<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Skenario uji minimal Paket C
class AksesDokumenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function akun(string $role): User
    {
        return User::where('email', $role . '@example.test')->firstOrFail();
    }

    private function operasional(): int
    {
        return Kategori::where('nama', 'Operasional')->value('id');
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dokumen')->assertRedirect('/login');
    }

    public function test_pembaca_cari_sop_tanpa_aksi_tulis(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/dokumen?cari=SOP')
            ->assertOk()
            ->assertSee('SOP Laboratorium')
            ->assertDontSee('Panduan Praktikum')
            ->assertDontSee('Tambah Dokumen')
            ->assertDontSee('Hapus');
    }

    public function test_admin_filter_dan_cari_bersamaan(): void
    {
        $this->actingAs($this->akun('admin'))
            ->get('/dokumen?cari=SOP&kategori_id=' . $this->operasional())
            ->assertSee('SOP Laboratorium')
            ->assertDontSee('Panduan Praktikum')
            ->assertSee('Hapus');
    }

    public function test_admin_tambah_ubah_hapus(): void
    {
        $this->actingAs($this->akun('admin'));
        $data = ['nomor' => 'DK003', 'judul' => 'SOP Peminjaman', 'kategori_id' => $this->operasional()];

        $this->post('/dokumen', $data)->assertRedirect('/dokumen');
        $dokumen = Dokumen::where('nomor', 'DK003')->firstOrFail();

        $this->put("/dokumen/{$dokumen->id}", ['judul' => 'SOP Peminjaman Alat'] + $data)
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('dokumens', ['judul' => 'SOP Peminjaman Alat']);

        $this->delete("/dokumen/{$dokumen->id}")->assertRedirect('/dokumen');
        $this->assertDatabaseMissing('dokumens', ['nomor' => 'DK003']);
    }

    public function test_nomor_duplikat_ditolak(): void
    {
        $this->actingAs($this->akun('admin'))
            ->post('/dokumen', ['nomor' => 'DK001', 'judul' => 'Lain', 'kategori_id' => $this->operasional()])
            ->assertSessionHasErrors('nomor');
        $this->assertDatabaseCount('dokumens', 2);
    }

    public function test_pembaca_ditolak_di_semua_route_tulis(): void
    {
        $this->actingAs($this->akun('pembaca'));
        $id = Dokumen::where('nomor', 'DK001')->value('id');

        $this->get('/dokumen/create')->assertForbidden();
        $this->get("/dokumen/{$id}/edit")->assertForbidden();
        $this->post('/dokumen', [])->assertForbidden();
        $this->put("/dokumen/{$id}", [])->assertForbidden();
        $this->delete("/dokumen/{$id}")->assertForbidden();
        $this->assertDatabaseCount('dokumens', 2);
    }
}