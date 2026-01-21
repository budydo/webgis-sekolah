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
            <form id="schoolForm" action="{{ route('schools.update', $school) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="nama_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Sekolah *</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $school->nama_sekolah) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_sekolah') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                           placeholder="Contoh: SMA Negeri 1 Makassar" required>
                    @error('nama_sekolah')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                    <textarea id="alamat" name="alamat" rows="3" 
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('alamat') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                              placeholder="Masukkan alamat lengkap sekolah" required>{{ old('alamat', $school->alamat) }}</textarea>
                    @error('alamat')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude *</label>
                        <input type="number" id="latitude" name="latitude" value="{{ old('latitude', $school->latitude) }}" step="0.00000001"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('latitude') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                               placeholder="-5.16" required>
                        <p class="text-xs text-gray-500 mt-1">Klik peta untuk ubah koordinat</p>
                        @error('latitude')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude *</label>
                        <input type="number" id="longitude" name="longitude" value="{{ old('longitude', $school->longitude) }}" step="0.00000001"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('longitude') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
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
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('tahun_pembangunan') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                               placeholder="2000" required>
                        @error('tahun_pembangunan')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="jumlah_siswa" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Siswa *</label>
                        <input type="number" id="jumlah_siswa" name="jumlah_siswa" value="{{ old('jumlah_siswa', $school->jumlah_siswa) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('jumlah_siswa') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                               placeholder="500" required>
                        @error('jumlah_siswa')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="jenis_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Sekolah *</label>
                        <select id="jenis_sekolah" name="jenis_sekolah" 
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('jenis_sekolah') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                                required>
                            <option value="">-- Pilih Jenis Sekolah --</option>
                            <option value="SMA" {{ old('jenis_sekolah', $school->jenis_sekolah) == 'SMA' ? 'selected' : '' }}>SMA</option>
                            <option value="SMK" {{ old('jenis_sekolah', $school->jenis_sekolah) == 'SMK' ? 'selected' : '' }}>SMK</option>
                            <option value="MAN" {{ old('jenis_sekolah', $school->jenis_sekolah) == 'MAN' ? 'selected' : '' }}>MAN</option>
                        </select>
                        @error('jenis_sekolah')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status *</label>
                        <select id="status" name="status" 
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('status') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                                required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Negeri" {{ old('status', $school->status) == 'Negeri' ? 'selected' : '' }}>Negeri</option>
                            <option value="Swasta" {{ old('status', $school->status) == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                        </select>
                        @error('status')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="kepala_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kepala Sekolah *</label>
                    <input type="text" id="kepala_sekolah" name="kepala_sekolah" value="{{ old('kepala_sekolah', $school->kepala_sekolah) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('kepala_sekolah') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                           placeholder="Contoh: Drs. Ahmad Saputra, M.Pd" required>
                    @error('kepala_sekolah')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="guru_bersertifikat" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Guru Bersertifikat *</label>
                        <input type="number" id="guru_bersertifikat" name="guru_bersertifikat" value="{{ old('guru_bersertifikat', $school->guru_bersertifikat) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('guru_bersertifikat') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}"
                               placeholder="0" min="0" required>
                        @error('guru_bersertifikat')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex items-end">
                        <label for="fasilitas_lengkap" class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" id="fasilitas_lengkap" name="fasilitas_lengkap" value="1" 
                                   class="w-5 h-5 border-gray-300 rounded focus:ring-2 focus:ring-blue-500" 
                                   {{ old('fasilitas_lengkap', $school->fasilitas_lengkap) ? 'checked' : '' }}>
                            <span class="text-sm font-semibold text-gray-700">Fasilitas Lengkap</span>
                        </label>
                    </div>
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
                    <button type="button" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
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

<!-- Confirmation Modal -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="bg-blue-600 text-white px-6 py-4 rounded-t-lg">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Perubahan Data
            </h3>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-4">Pastikan data berikut sudah benar sebelum diupdate:</p>
            <div id="confirmContent" class="bg-gray-50 rounded p-4 mb-6 text-sm space-y-2"></div>
            <div class="flex gap-3">
                <button type="button" id="cancelBtn" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                    Batal
                </button>
                <button type="button" id="confirmBtn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    Ya, Update Data
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Confirmation Modal -->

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

    // Form submission with validation
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        e.preventDefault();

        // Validasi form
        const nama = document.getElementById('nama_sekolah').value.trim();
        const alamat = document.getElementById('alamat').value.trim();
        const latitude = document.getElementById('latitude').value.trim();
        const longitude = document.getElementById('longitude').value.trim();
        const tahunPembangunan = document.getElementById('tahun_pembangunan').value.trim();
        const jumlahSiswa = document.getElementById('jumlah_siswa').value.trim();
        const kepalaSekolah = document.getElementById('kepala_sekolah').value.trim();
        const jenisSekolah = document.getElementById('jenis_sekolah').value;
        const status = document.getElementById('status').value;
        const guruBersertifikat = document.getElementById('guru_bersertifikat').value.trim();

        // Validasi field wajib
        const errors = [];
        if (!nama) errors.push('Nama sekolah tidak boleh kosong');
        if (!alamat) errors.push('Alamat tidak boleh kosong');
        if (!latitude || !longitude) errors.push('Lokasi peta harus dipilih');
        if (!tahunPembangunan) errors.push('Tahun pembangunan tidak boleh kosong');
        if (!jumlahSiswa) errors.push('Jumlah siswa tidak boleh kosong');
        if (!kepalaSekolah) errors.push('Nama kepala sekolah tidak boleh kosong');
        if (!jenisSekolah) errors.push('Jenis sekolah harus dipilih');
        if (!status) errors.push('Status harus dipilih');
        if (guruBersertifikat === '') errors.push('Jumlah guru bersertifikat tidak boleh kosong');

        // Validasi tahun pembangunan (harus 4 digit)
        if (tahunPembangunan && !/^\d{4}$/.test(tahunPembangunan)) {
            errors.push('Tahun pembangunan harus 4 digit');
        }

        // Validasi latitude dan longitude (range Indonesia)
        if (latitude && longitude) {
            const lat = parseFloat(latitude);
            const lng = parseFloat(longitude);
            if (lat < -11 || lat > 6 || lng < 95 || lng > 141) {
                errors.push('Koordinat tidak dalam range Indonesia');
            }
        }

        // Jika ada error, tampilkan
        if (errors.length > 0) {
            alert('Validasi Error:\n\n' + errors.join('\n'));
            return;
        }

        // Buat summary
        const fotoFile = document.getElementById('foto').files[0];
        const fasilitas = document.getElementById('fasilitas_lengkap').checked ? 'Ya' : 'Tidak';
        const summary = `Nama: ${nama}
Alamat: ${alamat}
Jenis: ${jenisSekolah}
Status: ${status}
Koordinat: ${latitude}, ${longitude}
Tahun: ${tahunPembangunan}
Jumlah Siswa: ${jumlahSiswa}
Kepala: ${kepalaSekolah}
Guru: ${guruBersertifikat}
Fasilitas: ${fasilitas}
${fotoFile ? `Foto Baru: ${fotoFile.name}` : ''}`;

        // Tampilkan confirmation modal
        if (confirm('Konfirmasi Perubahan Data:\n\n' + summary + '\n\nLanjutkan penyimpanan?')) {
            // Disable tombol dan tampilkan loading
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';

            // Submit form
            setTimeout(() => {
                document.getElementById('schoolForm').submit();
            }, 500);
        }
    });
</script>
@endpush

