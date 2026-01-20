@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('schools.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-6 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Sekolah
        </a>

        <!-- Main Card -->
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            <!-- Header Section with Photo -->
            <div class="relative h-64 bg-gradient-to-r from-blue-500 to-indigo-600">
                @if($school->foto && Storage::disk('public')->exists($school->foto))
                    <img src="{{ Storage::url($school->foto) }}" alt="{{ $school->nama_sekolah }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-school text-white" style="font-size: 80px;"></i>
                    </div>
                @endif
            </div>

            <!-- Content Section -->
            <div class="p-8">
                <!-- School Name & Type Badge -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $school->nama_sekolah }}</h1>
                        <div class="flex flex-wrap gap-2">
                            <!-- Jenis Sekolah Badge -->
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                @if($school->jenis_sekolah === 'SMA') bg-blue-100 text-blue-800
                                @elseif($school->jenis_sekolah === 'SMK') bg-purple-100 text-purple-800
                                @else bg-green-100 text-green-800 @endif">
                                <i class="fas fa-book mr-2"></i> {{ $school->jenis_sekolah }}
                            </span>
                            
                            <!-- Status Badge -->
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                @if($school->status === 'Negeri') bg-indigo-100 text-indigo-800
                                @else bg-orange-100 text-orange-800 @endif">
                                <i class="fas @if($school->status === 'Negeri') fa-building @else fa-briefcase @endif mr-2"></i>
                                {{ $school->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <a href="{{ route('schools.edit', $school->id) }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-edit mr-2"></i> Edit
                        </a>
                        <form action="{{ route('schools.destroy', $school->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus sekolah ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Information Grid -->
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Alamat -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-red-500 mr-2"></i> Alamat
                            </label>
                            <p class="text-gray-900 leading-relaxed">{{ $school->alamat }}</p>
                        </div>

                        <!-- Koordinat -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-compass text-blue-500 mr-2"></i> Koordinat Lokasi
                            </label>
                            <div class="flex flex-col space-y-2">
                                <p class="text-gray-900"><span class="font-medium">Latitude:</span> {{ number_format($school->latitude, 8) }}</p>
                                <p class="text-gray-900"><span class="font-medium">Longitude:</span> {{ number_format($school->longitude, 8) }}</p>
                            </div>
                        </div>

                        <!-- Tahun Pembangunan -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar text-yellow-500 mr-2"></i> Tahun Pembangunan
                            </label>
                            <p class="text-gray-900 text-lg font-medium">{{ $school->tahun_pembangunan }}</p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Kepala Sekolah -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-tie text-purple-500 mr-2"></i> Kepala Sekolah
                            </label>
                            <p class="text-gray-900 text-lg">{{ $school->kepala_sekolah }}</p>
                        </div>

                        <!-- Jumlah Siswa -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-users text-green-500 mr-2"></i> Jumlah Siswa
                            </label>
                            <p class="text-gray-900 text-4xl font-bold text-green-600">{{ number_format($school->jumlah_siswa) }}</p>
                        </div>

                        <!-- Tanggal Ditambahkan -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clock text-indigo-500 mr-2"></i> Ditambahkan
                            </label>
                            <p class="text-gray-900">{{ $school->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Map Section -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <label class="block text-sm font-semibold text-gray-700 mb-4">
                        <i class="fas fa-map text-blue-500 mr-2"></i> Lokasi di Peta
                    </label>
                    <div id="map" style="height: 400px; border-radius: 8px; overflow: hidden;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<script>
    // Initialize map centered on school
    const map = L.map('map').setView([{{ $school->latitude }}, {{ $school->longitude }}], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Add marker for school
    L.marker([{{ $school->latitude }}, {{ $school->longitude }}])
        .bindPopup(`<strong>{{ $school->nama_sekolah }}</strong><br>{{ $school->alamat }}`)
        .openPopup()
        .addTo(map);

    // Slight pause to allow map to initialize properly before invalidating size
    setTimeout(() => {
        map.invalidateSize();
    }, 100);
</script>

@endsection
