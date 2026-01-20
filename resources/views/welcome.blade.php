@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-600 flex items-center justify-center overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob top-0 left-10"></div>
        <div class="absolute w-80 h-80 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob top-40 right-10 animation-delay-2000"></div>
        <div class="absolute w-80 h-80 bg-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob -bottom-8 left-20 animation-delay-4000"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="text-white space-y-6">
                <h1 class="text-5xl md:text-6xl font-bold leading-tight">
                    WebGIS Sekolah
                    <span class="block text-blue-200">Kota Makassar</span>
                </h1>
                <p class="text-xl text-blue-100 leading-relaxed">
                    Sistem informasi geografis yang komprehensif untuk memetakan dan mengelola data Sekolah Menengah Atas di Kota Makassar. Akses informasi lengkap, peta interaktif, dan analytics sekolah dengan mudah.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition transform hover:scale-105">
                        <i class="fas fa-tachometer-alt mr-3"></i> Ke Dashboard
                    </a>
                    <a href="{{ route('schools.index') }}" class="inline-flex items-center justify-center px-8 py-4 bg-blue-700 text-white font-bold rounded-lg hover:bg-blue-800 transition border-2 border-white">
                        <i class="fas fa-list mr-3"></i> Lihat Daftar Sekolah
                    </a>
                </div>
            </div>

            <!-- Right Content - Feature Preview -->
            <div class="hidden md:flex justify-center">
                <div class="relative w-full h-96">
                    <!-- Floating Card 1 -->
                    <div class="absolute top-0 right-0 bg-white rounded-lg shadow-2xl p-6 w-72 transform hover:scale-105 transition">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-school text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Total Sekolah</p>
                                <p class="text-2xl font-bold text-gray-900">102+</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">Sekolah terdaftar di Makassar</p>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="absolute bottom-12 left-0 bg-white rounded-lg shadow-2xl p-6 w-72 transform hover:scale-105 transition">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Total Siswa</p>
                                <p class="text-2xl font-bold text-gray-900">50K+</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">Siswa aktif</p>
                    </div>

                    <!-- Floating Card 3 -->
                    <div class="absolute bottom-0 right-12 bg-white rounded-lg shadow-2xl p-6 w-72 transform hover:scale-105 transition">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-map text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Peta Interaktif</p>
                                <p class="text-2xl font-bold text-gray-900">Live</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">Tracking lokasi real-time</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
            <p class="text-xl text-gray-600">Kelola data sekolah dengan mudah dan efisien</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-map-marked-alt text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Peta Interaktif</h3>
                <p class="text-gray-600">Visualisasi lokasi sekolah di peta Makassar dengan marker dan informasi lengkap setiap sekolah.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-database text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Database Lengkap</h3>
                <p class="text-gray-600">Data sekolah, siswa, kepala sekolah, dan informasi detail lainnya tersimpan dengan aman dan terstruktur.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-search text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pencarian & Filter</h3>
                <p class="text-gray-600">Cari sekolah dengan mudah menggunakan nama, alamat, atau kepala sekolah dengan fitur filter real-time.</p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-chart-bar text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Analytics & Statistik</h3>
                <p class="text-gray-600">Lihat statistik lengkap jumlah sekolah, siswa, dan informasi demografis lainnya dalam satu dashboard.</p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-edit text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">CRUD Operations</h3>
                <p class="text-gray-600">Tambah, edit, dan hapus data sekolah dengan antarmuka yang user-friendly dan validasi lengkap.</p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-cyan-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-mobile-alt text-cyan-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Responsive Design</h3>
                <p class="text-gray-600">Akses aplikasi di desktop, tablet, atau smartphone dengan tampilan yang optimal di semua perangkat.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">102+</div>
                <p class="text-gray-600 font-medium">Sekolah Terdaftar</p>
                <p class="text-sm text-gray-500">Di Kota Makassar</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">50K+</div>
                <p class="text-gray-600 font-medium">Siswa Aktif</p>
                <p class="text-sm text-gray-500">Data real-time</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">150+</div>
                <p class="text-gray-600 font-medium">Kepala Sekolah</p>
                <p class="text-sm text-gray-500">Terdaftar</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-red-600 mb-2">24/7</div>
                <p class="text-gray-600 font-medium">Akses Data</p>
                <p class="text-sm text-gray-500">Sistem online</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-indigo-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h2 class="text-4xl font-bold mb-4">Siap Memulai?</h2>
        <p class="text-xl text-blue-100 mb-8">Akses dashboard dan kelola data sekolah dengan mudah</p>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition transform hover:scale-105">
            <i class="fas fa-arrow-right mr-3"></i> Masuk ke Dashboard
        </a>
    </div>
</section>

<!-- CSS for animations -->
<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endsection
