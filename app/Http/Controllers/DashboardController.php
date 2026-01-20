<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics
     */
    public function index(): View
    {
        // Total counts
        $totalSekolah = School::count();
        $totalSiswa = School::sum('jumlah_siswa');
        $ratarataSiswa = $totalSekolah > 0 ? round($totalSiswa / $totalSekolah) : 0;

        // Count by type
        $jenisSekolah = [
            'SMA' => School::where('jenis_sekolah', 'SMA')->count(),
            'SMK' => School::where('jenis_sekolah', 'SMK')->count(),
            'MAN' => School::where('jenis_sekolah', 'MAN')->count(),
        ];

        // Most common type
        $jenisSekolahTerbanyak = collect($jenisSekolah)->sortByDesc(function($value) {
            return $value;
        })->first() > 0 ? [
            'jenis' => collect($jenisSekolah)->sortByDesc(function($value) {
                return $value;
            })->keys()->first(),
            'count' => collect($jenisSekolah)->sortByDesc(function($value) {
                return $value;
            })->first()
        ] : ['jenis' => 'SMA', 'count' => 0];

        // Count by status
        $statusSekolah = [
            'Negeri' => School::where('status', 'Negeri')->count(),
            'Swasta' => School::where('status', 'Swasta')->count(),
        ];

        // Facilities and certification statistics
        $sekolahFasilitasLengkap = School::where('fasilitas_lengkap', true)->count();
        $sekolahGuruBersertifikat = School::where('guru_bersertifikat', '>', 0)->count();

        // Student statistics
        $siswaTerbanyak = School::max('jumlah_siswa') ?? 0;
        $siswaMinimal = School::min('jumlah_siswa') ?? 0;

        // Recent schools
        $sekolahTerbaru = School::orderBy('created_at', 'DESC')->take(5)->get();
        $sekolahTerbesar = School::orderBy('jumlah_siswa', 'DESC')->take(5)->get();

        // First school for recent display
        $sekolahTerbaruSingle = School::orderBy('created_at', 'DESC')->first();

        return view('dashboard', [
            'totalSekolah' => $totalSekolah,
            'totalSiswa' => $totalSiswa,
            'ratarataSiswa' => $ratarataSiswa,
            'jenisSekolah' => $jenisSekolah,
            'jenisSekolahTerbanyak' => $jenisSekolahTerbanyak,
            'statusSekolah' => $statusSekolah,
            'sekolahFasilitasLengkap' => $sekolahFasilitasLengkap,
            'sekolahGuruBersertifikat' => $sekolahGuruBersertifikat,
            'siswaTerbanyak' => $siswaTerbanyak,
            'siswaMinimal' => $siswaMinimal,
            'sekolahTerbaru' => $sekolahTerbaru,
            'sekolahTerbesar' => $sekolahTerbesar,
            'sekolahTerbaruSingle' => $sekolahTerbaruSingle,
        ]);
    }
}
