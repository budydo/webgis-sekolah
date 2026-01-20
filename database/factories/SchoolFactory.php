<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<School>
     */
    protected $model = School::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama_sekolah' => 'SMA ' . $this->faker->word() . ' ' . $this->faker->word(),
            'alamat' => $this->faker->address(),
            'latitude' => $this->faker->latitude(-5.20, -5.12),
            'longitude' => $this->faker->longitude(119.30, 119.50),
            'tahun_pembangunan' => $this->faker->year(),
            'jumlah_siswa' => $this->faker->numberBetween(200, 1500),
            'kepala_sekolah' => 'Drs. ' . $this->faker->name(),
        ];
    }
}
