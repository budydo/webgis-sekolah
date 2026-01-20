

<?php $__env->startSection('title', 'Tambah Sekolah'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<style>
    #mapCreate {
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Tambah Data Sekolah Baru</h2>
    <p class="text-gray-600 mt-2">Klik pada peta untuk mengisi koordinat otomatis</p>
</div>

<div class="grid grid-cols-3 gap-6">
    <!-- Form -->
    <div class="col-span-2">
        <div class="bg-white shadow-lg rounded-lg p-8">
            <form id="schoolForm" action="<?php echo e(route('schools.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="mb-6">
                    <label for="nama_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Sekolah *</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" value="<?php echo e(old('nama_sekolah')); ?>" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['nama_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Contoh: SMA Negeri 1 Makassar" required>
                    <?php $__errorArgs = ['nama_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-6">
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                    <textarea id="alamat" name="alamat" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                              placeholder="Masukkan alamat lengkap sekolah" required><?php echo e(old('alamat')); ?></textarea>
                    <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude *</label>
                        <input type="number" id="latitude" name="latitude" value="<?php echo e(old('latitude')); ?>" step="0.00000001"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="-5.16" required>
                        <p class="text-xs text-gray-500 mt-1">Klik peta untuk isi otomatis</p>
                        <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude *</label>
                        <input type="number" id="longitude" name="longitude" value="<?php echo e(old('longitude')); ?>" step="0.00000001"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="119.40" required>
                        <p class="text-xs text-gray-500 mt-1">Klik peta untuk isi otomatis</p>
                        <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tahun_pembangunan" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Pembangunan *</label>
                        <input type="number" id="tahun_pembangunan" name="tahun_pembangunan" value="<?php echo e(old('tahun_pembangunan')); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['tahun_pembangunan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="2000" required>
                        <?php $__errorArgs = ['tahun_pembangunan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="jumlah_siswa" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Siswa *</label>
                        <input type="number" id="jumlah_siswa" name="jumlah_siswa" value="<?php echo e(old('jumlah_siswa')); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['jumlah_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="500" required>
                        <?php $__errorArgs = ['jumlah_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="kepala_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kepala Sekolah *</label>
                    <input type="text" id="kepala_sekolah" name="kepala_sekolah" value="<?php echo e(old('kepala_sekolah')); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['kepala_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Contoh: Drs. Ahmad Yani, M.Pd" required>
                    <?php $__errorArgs = ['kepala_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-6">
                    <label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">Foto Sekolah (Opsional)</label>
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
                    <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex justify-between pt-6 border-t">
                    <a href="<?php echo e(route('schools.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                        Batal
                    </a>
                    <button type="button" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Simpan Data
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
            <div id="mapCreate"></div>
            <div class="map-info" id="mapInfo">
                <i class="fas fa-info-circle mr-2"></i>
                Klik pada peta untuk mengisi koordinat latitude & longitude
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="bg-blue-600 text-white px-6 py-4 rounded-t-lg">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Data
            </h3>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-4">Pastikan data berikut sudah benar sebelum disimpan:</p>
            <div id="confirmContent" class="bg-gray-50 rounded p-4 mb-6 text-sm space-y-2"></div>
            <div class="flex gap-3">
                <button type="button" id="cancelBtn" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                    Batal
                </button>
                <button type="button" id="confirmBtn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    Ya, Simpan Data
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    // Inisialisasi peta
    const mapCreate = L.map('mapCreate').setView([-5.16, 119.40], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(mapCreate);

    let currentMarker = null;

    // Click on map untuk set coordinates
    mapCreate.on('click', function(e) {
        const lat = e.latlng.lat.toFixed(8);
        const lng = e.latlng.lng.toFixed(8);

        // Update input fields
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Remove old marker
        if (currentMarker) {
            mapCreate.removeLayer(currentMarker);
        }

        // Add new marker
        currentMarker = L.marker([lat, lng]).addTo(mapCreate)
            .bindPopup(`<strong>Lokasi Terpilih</strong><br>Lat: ${lat}<br>Lng: ${lng}`)
            .openPopup();

        // Update info
        document.getElementById('mapInfo').innerHTML = 
            `<i class="fas fa-map-pin text-green-600 mr-2"></i><strong>Lokasi terpilih:</strong><br>Latitude: ${lat}<br>Longitude: ${lng}`;
    });

    // Set initial marker jika latitude & longitude sudah ada
    const latInit = document.getElementById('latitude').value;
    const lngInit = document.getElementById('longitude').value;
    if (latInit && lngInit) {
        const lat = parseFloat(latInit);
        const lng = parseFloat(lngInit);
        currentMarker = L.marker([lat, lng]).addTo(mapCreate).bindPopup('Lokasi Saat Ini').openPopup();
        mapCreate.setView([lat, lng], 14);
    }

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

    // Form submission dengan confirmation
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        e.preventDefault();

        // Validasi required fields
        const nama = document.getElementById('nama_sekolah').value;
        const alamat = document.getElementById('alamat').value;
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;
        const tahun = document.getElementById('tahun_pembangunan').value;
        const siswa = document.getElementById('jumlah_siswa').value;
        const kepala = document.getElementById('kepala_sekolah').value;

        if (!nama || !alamat || !lat || !lng || !tahun || !siswa || !kepala) {
            alert('Mohon isi semua field yang wajib (*)');
            return;
        }

        // Buat summary
        const fotoFile = document.getElementById('foto').files[0];
        const summary = `
            <div class="space-y-2">
                <p><strong>Nama Sekolah:</strong> ${nama}</p>
                <p><strong>Alamat:</strong> ${alamat}</p>
                <p><strong>Koordinat:</strong> ${lat}, ${lng}</p>
                <p><strong>Tahun:</strong> ${tahun}</p>
                <p><strong>Jumlah Siswa:</strong> ${siswa}</p>
                <p><strong>Kepala Sekolah:</strong> ${kepala}</p>
                ${fotoFile ? `<p><strong>Foto:</strong> ${fotoFile.name}</p>` : '<p><strong>Foto:</strong> Tidak ada</p>'}
            </div>
        `;

        document.getElementById('confirmContent').innerHTML = summary;
        document.getElementById('confirmModal').classList.remove('hidden');
    });

    document.getElementById('cancelBtn').addEventListener('click', function() {
        document.getElementById('confirmModal').classList.add('hidden');
    });

    document.getElementById('confirmBtn').addEventListener('click', function() {
        document.getElementById('schoolForm').submit();
    });

    // Close modal jika klik area luar
    document.getElementById('confirmModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\webgis_sekolah\resources\views/schools/create.blade.php ENDPATH**/ ?>