<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolEditDebugTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test edit school page loads with authentication
     */
    public function test_edit_page_loads_with_auth(): void
    {
        // Create user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Create school
        $school = School::create([
            'nama_sekolah' => 'SMA Test',
            'alamat' => 'Jalan Test',
            'latitude' => -8.6753,
            'longitude' => 120.4437,
            'tahun_pembangunan' => 2000,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Test',
            'jenis_sekolah' => 'SMA',
            'status' => 'Negeri',
            'guru_bersertifikat' => 20,
            'fasilitas_lengkap' => true,
        ]);

        // Test unauthenticated access
        $response = $this->get("/schools/{$school->id}/edit");
        $response->assertRedirect('/login');

        // Test authenticated access
        $response = $this->actingAs($user)->get("/schools/{$school->id}/edit");
        $response->assertStatus(200);
        $response->assertViewIs('schools.edit');
        $response->assertViewHas('school', $school);
    }

    /**
     * Test update school with all required fields
     */
    public function test_update_school_with_all_fields(): void
    {
        // Create authenticated user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Create school
        $school = School::create([
            'nama_sekolah' => 'SMA Test Original',
            'alamat' => 'Jalan Test Original',
            'latitude' => -8.6753,
            'longitude' => 120.4437,
            'tahun_pembangunan' => 2000,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Test Original',
            'jenis_sekolah' => 'SMA',
            'status' => 'Negeri',
            'guru_bersertifikat' => 20,
            'fasilitas_lengkap' => true,
        ]);

        // Prepare update data
        $updateData = [
            'nama_sekolah' => 'SMA Test Updated',
            'alamat' => 'Jalan Test Updated',
            'latitude' => -8.6800,
            'longitude' => 120.4500,
            'tahun_pembangunan' => 2005,
            'jumlah_siswa' => 600,
            'kepala_sekolah' => 'Drs. Test Updated',
            'jenis_sekolah' => 'SMA',
            'status' => 'Swasta',
            'guru_bersertifikat' => 25,
            'fasilitas_lengkap' => false,
        ];

        // Make PUT request
        $response = $this->actingAs($user)->put("/schools/{$school->id}", $updateData);

        // Check if redirected properly (not logout)
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();
        $this->assertNotNull($auth->user(), 'User should still be authenticated after update');
        
        // Check response
        $response->assertRedirect('/schools');

        // Verify data updated in database
        $this->assertDatabaseHas('schools', [
            'id' => $school->id,
            'nama_sekolah' => 'SMA Test Updated',
            'alamat' => 'Jalan Test Updated',
            'kepala_sekolah' => 'Drs. Test Updated',
        ]);
    }

    /**
     * Test update without required fields
     */
    public function test_update_school_validation_failure(): void
    {
        // Create authenticated user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Create school
        $school = School::create([
            'nama_sekolah' => 'SMA Test',
            'alamat' => 'Jalan Test',
            'latitude' => -8.6753,
            'longitude' => 120.4437,
            'tahun_pembangunan' => 2000,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Test',
            'jenis_sekolah' => 'SMA',
            'status' => 'Negeri',
            'guru_bersertifikat' => 20,
            'fasilitas_lengkap' => true,
        ]);

        // Make PUT request with missing fields
        $incompleteData = [
            'nama_sekolah' => 'SMA Test',
            'alamat' => 'Jalan Test',
            'latitude' => -8.6753,
            'longitude' => 120.4437,
            'tahun_pembangunan' => 2000,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Test',
            // Missing: jenis_sekolah, status, guru_bersertifikat
        ];

        $response = $this->actingAs($user)->put("/schools/{$school->id}", $incompleteData);

        // Should have validation errors
        $response->assertSessionHasErrors(['jenis_sekolah', 'status', 'guru_bersertifikat']);
        
        // User should still be authenticated
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();
        $this->assertNotNull($auth->user(), 'User should still be authenticated after validation error');
    }
}
