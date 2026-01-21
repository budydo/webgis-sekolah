<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolEditWithFileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test update dengan file upload
     */
    public function test_edit_with_file_upload()
    {
        // Setup storage
        Storage::fake('public');

        // Buat user test
        $user = User::factory()->create([
            'role' => 'staff',
        ]);

        // Buat school test
        $school = School::create([
            'nama_sekolah' => 'SMA Test Original',
            'alamat' => 'Jalan Test Original',
            'latitude' => -8.6753,
            'longitude' => 120.4437,
            'tahun_pembangunan' => 2000,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Original',
            'jenis_sekolah' => 'SMA',
            'status' => 'Negeri',
            'guru_bersertifikat' => 20,
            'fasilitas_lengkap' => true,
            'foto' => null,
        ]);

        // Login
        $this->actingAs($user);

        // Prepare update data dengan file upload
        $updateData = [
            'nama_sekolah' => 'SMA Test Updated',
            'alamat' => 'Jalan Test Updated',
            'latitude' => -8.6800,
            'longitude' => 120.4500,
            'tahun_pembangunan' => 2005,
            'jumlah_siswa' => 600,
            'kepala_sekolah' => 'Drs. Updated',
            'jenis_sekolah' => 'SMA',
            'status' => 'Swasta',
            'guru_bersertifikat' => 25,
            'fasilitas_lengkap' => '1',
            'foto' => UploadedFile::fake()->image('test.jpg', 400, 300),
        ];

        // Submit form PUT request dengan file
        $response = $this->put("/schools/{$school->id}", $updateData);

        // Verify
        echo "Status: " . $response->getStatusCode() . "\n";
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();
        echo "Auth: " . ($auth->check() ? 'YES' : 'NO') . "\n";

        $response->assertRedirect('/schools');

        // Cek file tersimpan
        $school->refresh();
        $this->assertNotNull($school->foto);
        /** @var \Illuminate\Contracts\Filesystem\Filesystem $disk */
        $disk = Storage::disk('public');
        $this->assertTrue($disk->exists($school->foto));
    }
}
