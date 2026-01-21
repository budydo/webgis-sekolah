<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolEditFormTest extends TestCase
{
    /**
     * Test form edit and update dengan data yang valid
     */
    public function test_edit_and_update_with_valid_data()
    {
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
        ]);

        // Login
        $this->actingAs($user);

        // Cek bahwa edit page bisa diakses
        $response = $this->get("/schools/{$school->id}/edit");
        $response->assertStatus(200);
        $response->assertViewIs('schools.edit');

        // Prepare updated data dengan SEMUA field yang required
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
        ];

        // Submit form PUT request
        $response = $this->put("/schools/{$school->id}", $updateData);

        // Verify response
        echo "Response status: " . $response->getStatusCode() . "\n";
        echo "Response location: " . ($response->headers->get('location') ?? 'NO REDIRECT') . "\n";
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();
        echo "User authenticated: " . ($auth->check() ? 'YES' : 'NO') . "\n";

        // Assertions
        $response->assertRedirect('/schools');

        // Cek data di database
        $this->assertDatabaseHas('schools', [
            'id' => $school->id,
            'nama_sekolah' => 'SMA Test Updated',
            'kepala_sekolah' => 'Drs. Updated',
            'jumlah_siswa' => 600,
        ]);
    }
}
