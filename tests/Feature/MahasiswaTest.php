<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    private function dataMahasiswa(array $overrides = []): array
    {
        return array_merge([
            'nim' => '13242520064',
            'nama' => 'M Ghiffari',
            'prodi' => 'Teknologi Informasi',
            'jenis_kelamin' => 'Laki-laki',
            'nomor_hp' => '081234567890',
            'email' => 'ghiffari@example.com',
            'alamat' => 'Kotamobagu',
        ], $overrides);
    }

    public function test_halaman_data_mahasiswa_dapat_dibuka(): void
    {
        $response = $this->get(route('mahasiswa'));

        $response->assertStatus(200);
        $response->assertSee('Data Mahasiswa');
    }

    public function test_halaman_tambah_mahasiswa_dapat_dibuka(): void
    {
        $response = $this->get(route('mahasiswa.tambah'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Mahasiswa');
    }

    public function test_halaman_edit_mahasiswa_dapat_dibuka(): void
    {
        $mahasiswa = Mahasiswa::create($this->dataMahasiswa());

        $response = $this->get(route('mahasiswa.edit', $mahasiswa));

        $response->assertStatus(200);
        $response->assertSee('Edit Mahasiswa');
        $response->assertSee($mahasiswa->nama);
    }

    public function test_data_mahasiswa_dapat_disimpan(): void
    {
        $response = $this->post(route('mahasiswa.store'), $this->dataMahasiswa());

        $response->assertRedirect(route('mahasiswa'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '13242520064',
            'nama' => 'M Ghiffari',
            'nomor_hp' => '081234567890',
        ]);
    }

    public function test_data_mahasiswa_dapat_diupdate(): void
    {
        $mahasiswa = Mahasiswa::create($this->dataMahasiswa());

        $response = $this->put(route('mahasiswa.update', $mahasiswa), $this->dataMahasiswa([
            'nama' => 'M Ghiffari Updated',
            'nomor_hp' => '081298765432',
        ]));

        $response->assertRedirect(route('mahasiswa'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('mahasiswas', [
            'id' => $mahasiswa->id,
            'nama' => 'M Ghiffari Updated',
            'nomor_hp' => '081298765432',
        ]);
    }

    public function test_data_mahasiswa_dapat_dihapus(): void
    {
        $mahasiswa = Mahasiswa::create($this->dataMahasiswa());

        $response = $this->delete(route('mahasiswa.destroy', $mahasiswa));

        $response->assertRedirect(route('mahasiswa'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('mahasiswas', [
            'id' => $mahasiswa->id,
        ]);
    }

    public function test_foto_mahasiswa_dapat_diupload_dan_ikut_terhapus(): void
    {
        Storage::fake('public');

        $foto = UploadedFile::fake()->createWithContent(
            'foto.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );

        $response = $this->post(route('mahasiswa.store'), $this->dataMahasiswa([
            'foto' => $foto,
        ]));

        $response->assertRedirect(route('mahasiswa'));

        $mahasiswa = Mahasiswa::firstOrFail();

        $this->assertNotNull($mahasiswa->foto);
        Storage::disk('public')->assertExists($mahasiswa->foto);

        $this->delete(route('mahasiswa.destroy', $mahasiswa))->assertRedirect(route('mahasiswa'));

        Storage::disk('public')->assertMissing($mahasiswa->foto);
    }

    public function test_nim_mahasiswa_harus_unik(): void
    {
        Mahasiswa::create($this->dataMahasiswa());

        $response = $this
            ->from(route('mahasiswa.tambah'))
            ->post(route('mahasiswa.store'), $this->dataMahasiswa([
                'nama' => 'Mahasiswa Lain',
                'prodi' => 'Sistem Informasi',
                'jenis_kelamin' => 'Perempuan',
            ]));

        $response->assertRedirect(route('mahasiswa.tambah'));
        $response->assertSessionHasErrors('nim');

        $this->assertDatabaseCount('mahasiswas', 1);
    }
}
