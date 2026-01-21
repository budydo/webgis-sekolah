<?php

namespace Tests\Feature;

use App\Models\School;
use Tests\TestCase;

class SchoolTest extends TestCase
{
    /**
     * Test get schools index page
     */
    public function test_schools_index_page_loads(): void
    {
        $response = $this->get('/schools');
        
        $response->assertStatus(200);
        $response->assertViewIs('schools.index');
        $response->assertViewHas('schools');
    }

    /**
     * Test create school page loads
     */
    public function test_create_school_page_loads(): void
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/schools/create');
        
        $response->assertStatus(200);
        $response->assertViewIs('schools.create');
    }

    /**
     * Test store new school with valid data
     */
    public function test_store_school_with_valid_data(): void
    {
        // Create and authenticate a user first
        $user = \App\Models\User::factory()->create(['is_super_user' => true]);
        $this->actingAs($user);

        $data = [
            'nama_sekolah' => 'SMA Test New',
            'alamat' => 'Jalan Test No. 1, Makassar',
            'latitude' => -5.16,
            'longitude' => 119.40,
            'tahun_pembangunan' => 2024,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Drs. Test, M.Pd',
            'jenis_sekolah' => 'SMA',
            'status' => 'Negeri',
            'guru_bersertifikat' => 25,
            'fasilitas_lengkap' => true,
        ];

        $response = $this->post('/schools', $data);
        
        $response->assertRedirect('/schools');
        $this->assertDatabaseHas('schools', ['nama_sekolah' => 'SMA Test New']);
    }

    /**
     * Test store school with invalid data (empty nama_sekolah)
     */
    public function test_store_school_with_invalid_data(): void
    {
        $data = [
            'nama_sekolah' => '', // Invalid - required
            'alamat' => 'Jalan Test',
            'latitude' => -5.16,
            'longitude' => 119.40,
            'tahun_pembangunan' => 2024,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Test',
        ];

        $response = $this->post('/schools', $data);
        
        $response->assertSessionHasErrors(['nama_sekolah']);
    }

    /**
     * Test latitude validation
     */
    public function test_latitude_validation(): void
    {
        $data = [
            'nama_sekolah' => 'SMA Test',
            'alamat' => 'Jalan Test',
            'latitude' => 'invalid', // Invalid - not numeric
            'longitude' => 119.40,
            'tahun_pembangunan' => 2024,
            'jumlah_siswa' => 500,
            'kepala_sekolah' => 'Test',
        ];

        $response = $this->post('/schools', $data);
        
        $response->assertSessionHasErrors(['latitude']);
    }

    /**
     * Test jumlah_siswa validation
     */
    public function test_jumlah_siswa_validation(): void
    {
        $data = [
            'nama_sekolah' => 'SMA Test',
            'alamat' => 'Jalan Test',
            'latitude' => -5.16,
            'longitude' => 119.40,
            'tahun_pembangunan' => 2024,
            'jumlah_siswa' => 'invalid', // Invalid - not integer
            'kepala_sekolah' => 'Test',
        ];

        $response = $this->post('/schools', $data);
        
        $response->assertSessionHasErrors(['jumlah_siswa']);
    }

    /**
     * Test edit school page
     */
    public function test_edit_school_page_loads(): void
    {
        $school = School::first();
        
        $response = $this->get("/schools/{$school->id}/edit");
        
        $response->assertStatus(200);
        $response->assertViewIs('schools.edit');
        $response->assertViewHas('school');
    }

    /**
     * Test update school data
     */
    public function test_update_school(): void
    {
        $school = School::first();
        
        $data = [
            'nama_sekolah' => 'SMA Updated',
            'alamat' => 'Jalan Updated',
            'latitude' => -5.16,
            'longitude' => 119.40,
            'tahun_pembangunan' => 2024,
            'jumlah_siswa' => 600,
            'kepala_sekolah' => 'Drs. Updated, M.Pd',
        ];

        $response = $this->put("/schools/{$school->id}", $data);
        
        $response->assertRedirect('/schools');
        $this->assertDatabaseHas('schools', ['id' => $school->id, 'nama_sekolah' => 'SMA Updated']);
    }

    /**
     * Test delete school
     */
    public function test_delete_school(): void
    {
        $school = School::factory()->create();
        
        $response = $this->delete("/schools/{$school->id}");
        
        $response->assertRedirect('/schools');
        $this->assertDatabaseMissing('schools', ['id' => $school->id]);
    }

    /**
     * Test map page loads
     */
    public function test_map_page_loads(): void
    {
        $response = $this->get('/map');
        
        $response->assertStatus(200);
        $response->assertViewIs('map.index');
    }

    /**
     * Test API schools endpoint
     */
    public function test_api_schools_endpoint(): void
    {
        $response = $this->getJson('/api/schools');
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'nama_sekolah',
                    'alamat',
                    'latitude',
                    'longitude',
                    'tahun_pembangunan',
                    'jumlah_siswa',
                    'kepala_sekolah',
                    'created_at',
                    'updated_at',
                ]
            ],
            'count',
        ]);
        
        $response->assertJsonPath('success', true);
        $this->assertGreaterThan(0, $response->json('count'));
    }

    /**
     * Test seeder created 100 schools
     */
    public function test_seeder_created_100_schools(): void
    {
        $count = School::count();
        
        $this->assertGreaterThanOrEqual(100, $count);
    }

    /**
     * Test school model attributes
     */
    public function test_school_model_attributes(): void
    {
        $school = School::first();
        
        $this->assertNotNull($school->nama_sekolah);
        $this->assertNotNull($school->alamat);
        $this->assertNotNull($school->latitude);
        $this->assertNotNull($school->longitude);
        $this->assertNotNull($school->tahun_pembangunan);
        $this->assertNotNull($school->jumlah_siswa);
        $this->assertNotNull($school->kepala_sekolah);
    }

    /**
     * Test school model fillable
     */
    public function test_school_model_fillable(): void
    {
        $fillable = (new School())->getFillable();
        
        $this->assertContains('nama_sekolah', $fillable);
        $this->assertContains('alamat', $fillable);
        $this->assertContains('latitude', $fillable);
        $this->assertContains('longitude', $fillable);
        $this->assertContains('tahun_pembangunan', $fillable);
        $this->assertContains('jumlah_siswa', $fillable);
        $this->assertContains('kepala_sekolah', $fillable);
    }
}
