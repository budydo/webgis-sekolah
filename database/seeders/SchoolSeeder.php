<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data nama sekolah yang realistis untuk Makassar
        $namaSekolah = [
            'SMA Negeri 1 Makassar',
            'SMA Negeri 2 Makassar',
            'SMA Negeri 3 Makassar',
            'SMA Negeri 4 Makassar',
            'SMA Negeri 5 Makassar',
            'SMA Negeri 6 Makassar',
            'SMA Negeri 7 Makassar',
            'SMA Negeri 8 Makassar',
            'SMA Negeri 9 Makassar',
            'SMA Negeri 10 Makassar',
            'SMA Negeri 11 Makassar',
            'SMA Negeri 12 Makassar',
            'SMA Negeri 13 Makassar',
            'SMA Negeri 14 Makassar',
            'SMA Negeri 15 Makassar',
            'SMA Swasta Al-Azhar Makassar',
            'SMA Swasta Bina Bangsa Makassar',
            'SMA Swasta Cendekia Makassar',
            'SMA Swasta Dian Harapan Makassar',
            'SMA Swasta Erlangga Makassar',
            'SMA Swasta Fajar Makassar',
            'SMA Swasta Gajah Mada Makassar',
            'SMA Swasta Harapan Bangsa Makassar',
            'SMA Swasta Indonesia Makassar',
            'SMA Swasta Jaya Makassar',
            'SMA Swasta Kartika Makassar',
            'SMA Swasta Labakkang Makassar',
            'SMA Swasta Maju Jaya Makassar',
            'SMA Swasta Negeri Makassar',
            'SMA Swasta Oasis Makassar',
            'SMA Swasta Pancasila Makassar',
            'SMA Swasta Qur\'an Makassar',
            'SMA Swasta Raih Mimpi Makassar',
            'SMA Swasta Sinar Ilmu Makassar',
            'SMA Swasta Tunas Bangsa Makassar',
            'SMA Swasta Unggul Makassar',
            'SMA Swasta Visi Makassar',
            'SMA Swasta Wira Karya Makassar',
            'SMA Swasta Xenial Makassar',
            'SMA Swasta Yayasan Pendidikan Makassar',
            'SMA Swasta Zahra Makassar',
        ];

        // Nama-nama kepala sekolah yang realistis
        $namaKepalaSekolah = [
            'Drs. Ahmad Yani, M.Pd',
            'Drs. Budi Santoso, S.Pd',
            'Dra. Citra Dewi, M.Pd',
            'Drs. Dwi Prabowo, S.Pd',
            'Dra. Eka Putri, S.Pd',
            'Drs. Faizal Rahman, M.Pd',
            'Dra. Gita Sari, S.Pd',
            'Drs. Hendra Wijaya, M.Pd',
            'Dra. Indah Kusuma, S.Pd',
            'Drs. Jonil Pratama, M.Pd',
            'Dra. Kartini, S.Pd',
            'Drs. Lukman Hidayat, M.Pd',
            'Dra. Mila Ananda, S.Pd',
            'Drs. Noto Wijaya, M.Pd',
            'Dra. Octaviana, S.Pd',
            'Drs. Prio Sugianto, M.Pd',
            'Dra. Qatharina Rahmah, S.Pd',
            'Drs. Rizki Firmansyah, M.Pd',
            'Dra. Siti Nurhaliza, S.Pd',
            'Drs. Taufik Rahman, M.Pd',
            'Dra. Ulfah Zainab, S.Pd',
            'Drs. Vincensius Yoga, M.Pd',
            'Dra. Wahyu Primayana, S.Pd',
            'Drs. Xavers Santoso, M.Pd',
            'Dra. Yuli Astuti, S.Pd',
            'Drs. Zainal Abidin, M.Pd',
            'Dra. Amelia Santoso, S.Pd',
            'Drs. Bambang Sutrisno, M.Pd',
            'Dra. Citra Budiman, S.Pd',
            'Drs. Dadang Hermawan, M.Pd',
        ];

        // Beberapa contoh alamat
        $alamatBase = [
            'Jalan Sudirman No.',
            'Jalan Ahmad Yani No.',
            'Jalan Toddopuli No.',
            'Jalan Pettarani No.',
            'Jalan Letjend Pendidikan No.',
            'Jalan Balaikota No.',
            'Jalan Andi Pangeran Pettarani No.',
            'Jalan Raya Antang No.',
            'Jalan Serigala No.',
            'Jalan Gajah Mada No.',
            'Jalan Diponegoro No.',
            'Jalan Ratulangi No.',
            'Jalan Kajaolalido No.',
            'Jalan Somba Opu No.',
            'Jalan Ujung Pandang No.',
            'Jalan Soekarno Hatta No.',
            'Jalan Perintis Kemerdekaan No.',
            'Jalan Landak No.',
            'Jalan Maccini No.',
            'Jalan Bonto Maccini No.',
        ];

        $kota = ['Makassar', 'Makassar', 'Makassar', 'Makassar', 'Makassar'];

        // Koordinat Kota Makassar berkisar dari -5.12 hingga -5.20 latitude dan 119.30 hingga 119.50 longitude
        $baseLatitude = -5.16;
        $baseLongitude = 119.40;
        $latRange = 0.08;
        $longRange = 0.20;

        // Jenis sekolah dan status
        $jenisSekolah = ['SMA', 'SMK', 'MAN'];
        $statusSekolah = ['Negeri', 'Swasta'];

        // Buat 102 sekolah (100 + 2 tambahan untuk variansi data)
        for ($i = 1; $i <= 102; $i++) {
            $namaIndex = ($i - 1) % count($namaSekolah);
            $nomor = intdiv($i - 1, 3) + 1; // Ubah nomor setelah 3 sekolah
            
            // Tentukan jenis dan status berdasarkan nama sekolah
            $nama = $namaSekolah[$namaIndex];
            $isNegeri = strpos($nama, 'Negeri') !== false;
            
            School::create([
                'nama_sekolah' => str_replace('Makassar', "($nomor) Makassar", $nama),
                'alamat' => $alamatBase[($i - 1) % count($alamatBase)] . ' ' . $i . ', ' . $kota[($i - 1) % count($kota)],
                'latitude' => $baseLatitude + (rand(-100, 100) / 1000) * $latRange,
                'longitude' => $baseLongitude + (rand(-100, 100) / 1000) * $longRange,
                'tahun_pembangunan' => rand(1970, 2023),
                'jumlah_siswa' => rand(200, 1500),
                'kepala_sekolah' => $namaKepalaSekolah[($i - 1) % count($namaKepalaSekolah)],
                'jenis_sekolah' => $jenisSekolah[($i - 1) % count($jenisSekolah)],
                'status' => $isNegeri ? 'Negeri' : 'Swasta',
                'guru_bersertifikat' => rand(10, 80),
                'fasilitas_lengkap' => rand(0, 1) === 1,
            ]);
        }
    }
}
