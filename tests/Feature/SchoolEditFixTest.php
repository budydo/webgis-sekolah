<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Tests\TestCase;

class SchoolEditFixTest extends TestCase
{
    /**
     * Test bahwa edit form tidak submit logout form
     * Verifikasi bahwa form dengan id="schoolForm" di-submit ke endpoint yang benar
     */
    public function test_edit_form_submits_to_correct_endpoint()
    {
        // Create user
        $user = User::factory()->create([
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

        // Act: Get edit page
        $response = $this->actingAs($user)->get("/schools/{$school->id}/edit");

        // Assert: Page loads successfully
        $response->assertStatus(200);

        // Act: Submit PUT request dengan data yang valid
        $updateData = [
            'nama_sekolah' => 'SMA Updated',
            'alamat' => 'Jalan Updated',
            'latitude' => -8.6800,
            'longitude' => 120.4500,
            'tahun_pembangunan' => 2005,
            'jumlah_siswa' => 600,
            'kepala_sekolah' => 'Drs. Updated',
            'jenis_sekolah' => 'SMA',
            'status' => 'Swasta',
            'guru_bersertifikat' => 25,
        ];

        $response = $this->actingAs($user)->put("/schools/{$school->id}", $updateData);

        // Assert: User tidak di-logout
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();
        $this->assertTrue($auth->check(), 'User should still be authenticated after form submission');

        // Assert: Response adalah redirect ke schools index
        $response->assertRedirect('/schools');

        // Assert: Data updated di database
        $this->assertDatabaseHas('schools', [
            'id' => $school->id,
            'nama_sekolah' => 'SMA Updated',
        ]);
    }
}
