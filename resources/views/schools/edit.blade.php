@extends('layouts.dashboard')

@section('title', 'Edit Sekolah')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<style>
    #mapEdit {
        height: 400px;
        border-radius: 8px;
        margin-top: 10px;
        border: 2px solid #ddd;
    }
    
    .map-info {
        background-color: #f0f9ff;
        border-left: 4px solid #3b82f6;
        padding: 12px;
        margin-top: 10px;
        border-radius: 4px;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Edit Data Sekolah</h2>
    <p class="text-gray-600 mt-2">{{ $school->nama_sekolah }}</p>
</div>

<div class="grid grid-cols-3 gap-6">
    <!-- Form -->
    <div class="col-span-2">
        <div class="bg-white shadow-lg rounded-lg p-8">
            <form action="{{ route('schools.update', $school) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="nama_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Sekolah *</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $school->nama_sekolah) }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_sekolah') border-red-500 @enderror"
                           placeholder="Contoh: SMA Negeri 1 Makassar" required>
                    @error('nama_sekolah')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                    <textarea id="alamat" name="alamat" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror"
                              placeholder="Masukkan alamat lengkap sekolah" required>{{ old('alamat', $school->alamat) }}</textarea>
                    @error('alamat')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude *</label>
                        <input type="number" id="latitude" name="latitude" value="{{ old('latitude', $school->latitude) }}" step="0.00000001"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('latitude') border-red-500 @enderror"
                               placeholder="-5.16" required>
                        <p class="text-xs text-gray-500 mt-1">Klik peta untuk ubah koordinat</p>
                        @error('latitude')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude *</label>
                        <input type="number" id="longitude" name="longitude" value="{{ old('longitude', $school->longitude) }}" step="0.00000001"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('longitude') border-red-500 @enderror"
                               placeholder="119.40" required>
                        <p class="text-xs text-gray-500 mt-1">Klik peta untuk ubah koordinat</p>
                        @error('longitude')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tahun_pembangunan" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Pembangunan *</label>
                        <input type="number" id="tahun_pembangunan" name="tahun_pembangunan" value="{{ old('tahun_pembangunan', $school->tahun_pembangunan) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tahun_pembangunan') border-red-500 @enderror"
                               placeholder="2000" required>
                        @error('tahun_pembangunan')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="jumlah_siswa" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Siswa *</label>
                        <input type="number" id="jumlah_siswa" name="jumlah_siswa" value="{{ old('jumlah_siswa', $school->jumlah_siswa) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah_siswa') border-red-500 @enderror"
                               placeholder="500" required>
                        @error('jumlah_siswa')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="kepala_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kepala Sekolah *</label>
                    <input type="text" id="kepala_sekolah" name="kepala_sekolah" value="{{ old('kepala_sekolah', $school->kepala_sekolah) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kepala_sekolah') border-red-500 @enderror"
                           placeholder="Contoh: Drs. Ahmad Yani, M.Pd" required>
                    @error('kepala_sekolah')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">Foto Sekolah (Opsional)</label>
                    @if($school->foto && Storage::disk('public')->exists($school->foto))
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">Foto saat ini:</p>
                            <img src="{{ Storage::url($school->foto) }}" alt="Foto {{ $school->nama_sekolah }}" class="h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <div class="flex items-center justify-center w-full">
                        <label for="foto" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600"><span class="font-semibold">Klik untuk upload</span> atau drag & drop</p>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF (Max. 2MB)</p>
                            </div>
                            <input id="foto" type="file" name="foto" class="hidden" accept="image/*">
                        </label>
                    </div>
                    <div id="fotoPreview" class="mt-4"></div>
                    @error('foto')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-between pt-6 border-t">
                    <a href="{{ route('schools.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Map -->
    <div class="col-span-1">
        <div class="bg-white shadow-lg rounded-lg p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">
                <i class="fas fa-map text-blue-600 mr-2"></i>Peta Lokasi
            </h3>
            <div id="mapEdit"></div>
            <div class="map-info" id="mapInfo">
                <i class="fas fa-map-pin text-blue-600 mr-2"></i>
                Lokasi saat ini ditampilkan di peta
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    // Inisialisasi peta
    const mapEdit = L.map('mapEdit').setView([-5.16, 119.40], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(mapEdit);

    let currentMarker = null;

    // Set initial marker
    const latInit = {{ $school->latitude }};
    const lngInit = {{ $school->longitude }};
    currentMarker = L.marker([latInit, lngInit]).addTo(mapEdit).bindPopup('Lokasi Saat Ini').openPopup();
    mapEdit.setView([latInit, lngInit], 14);

    // Click on map untuk ubah coordinates
    mapEdit.on('click', function(e) {
        const lat = e.latlng.lat.toFixed(8);
        const lng = e.latlng.lng.toFixed(8);

        // Update input fields
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Remove old marker
        if (currentMarker) {
            mapEdit.removeLayer(currentMarker);
        }

        // Add new marker
        currentMarker = L.marker([lat, lng]).addTo(mapEdit)
            .bindPopup(`<strong>Lokasi Baru</strong><br>Lat: ${lat}<br>Lng: ${lng}`)
            .openPopup();

        // Update info
        document.getElementById('mapInfo').innerHTML = 
            `<i class="fas fa-map-pin text-green-600 mr-2"></i><strong>Lokasi diperbarui:</strong><br>Latitude: ${lat}<br>Longitude: ${lng}`;
    });

    // Preview foto
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('fotoPreview').innerHTML = 
                    `<img src="${event.target.result}" alt="Preview" class="w-full h-40 object-cover rounded-lg shadow">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush

