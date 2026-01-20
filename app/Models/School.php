<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'alamat',
        'latitude',
        'longitude',
        'tahun_pembangunan',
        'jumlah_siswa',
        'kepala_sekolah',
        'foto',
        'jenis_sekolah',
        'status',
        'guru_bersertifikat',
        'fasilitas_lengkap',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'tahun_pembangunan' => 'integer',
        'jumlah_siswa' => 'integer',
        'guru_bersertifikat' => 'integer',
        'fasilitas_lengkap' => 'boolean',
    ];
}
