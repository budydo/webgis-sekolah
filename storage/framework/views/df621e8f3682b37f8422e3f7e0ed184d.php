

<?php $__env->startSection('title', 'Dashboard - WebGIS Sekolah'); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Title -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-1">Ringkasan data dan statistik sekolah di Kota Makassar</p>
</div>

<!-- Row 1: Main Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Sekolah -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Sekolah</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e($totalSekolah); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-school text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>

    <!-- Total Siswa -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Siswa</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e(number_format($totalSiswa)); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-users text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>

    <!-- Rata-rata Siswa -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Rata-rata Siswa/Sekolah</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e(number_format($ratarataSiswa)); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-chart-bar text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: School Types -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total SMA -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total SMA</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e($jenisSekolah['SMA'] ?? 0); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-graduation-cap text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>

    <!-- Total SMK -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total SMK</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e($jenisSekolah['SMK'] ?? 0); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-wrench text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>

    <!-- Total MAN -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total MAN</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?php echo e($jenisSekolah['MAN'] ?? 0); ?></p>
            </div>
            <div class="p-3 bg-gray-100 rounded-lg">
                <i class="fas fa-mosque text-2xl text-gray-700"></i>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Status and Quick Statistics -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Status Breakdown -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6">Perbandingan Status Sekolah</h2>
        
        <!-- Negeri -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-700 font-medium">Negeri</span>
                <span class="text-2xl font-bold text-gray-900"><?php echo e($statusSekolah['Negeri'] ?? 0); ?></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo e($totalSekolah > 0 ? (($statusSekolah['Negeri'] ?? 0) / $totalSekolah * 100) : 0); ?>%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1"><?php echo e($totalSekolah > 0 ? round((($statusSekolah['Negeri'] ?? 0) / $totalSekolah * 100), 1) : 0); ?>%</p>
        </div>

        <!-- Swasta -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-700 font-medium">Swasta</span>
                <span class="text-2xl font-bold text-gray-900"><?php echo e($statusSekolah['Swasta'] ?? 0); ?></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-orange-500 h-2 rounded-full" style="width: <?php echo e($totalSekolah > 0 ? (($statusSekolah['Swasta'] ?? 0) / $totalSekolah * 100) : 0); ?>%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1"><?php echo e($totalSekolah > 0 ? round((($statusSekolah['Swasta'] ?? 0) / $totalSekolah * 100), 1) : 0); ?>%</p>
        </div>
    </div>

    <!-- Quick Statistics -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6">Statistik Cepat</h2>
        
        <div class="space-y-4">
            <!-- Fasilitas Lengkap -->
            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                <span class="text-gray-700 font-medium">Sekolah Fasilitas Lengkap</span>
                <span class="text-2xl font-bold text-gray-900"><?php echo e($sekolahFasilitasLengkap); ?></span>
            </div>

            <!-- Guru Bersertifikat -->
            <div class="flex justify-between items-center pt-2">
                <span class="text-gray-700 font-medium">Sekolah Guru Bersertifikat</span>
                <span class="text-2xl font-bold text-gray-900"><?php echo e($sekolahGuruBersertifikat); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">Peta Sebaran Sekolah</h2>
        <a href="<?php echo e(url('/map')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center space-x-1">
            <span>Lihat Peta Lengkap</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div id="dashboard-map" style="height: 400px; border-radius: 8px; overflow: hidden;"></div>
</div>

<!-- Recent Schools -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Sekolah Terbaru -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Sekolah Terbaru Ditambahkan</h2>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $sekolahTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sekolah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900"><?php echo e($sekolah->nama_sekolah); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($sekolah->created_at->format('d M Y')); ?></p>
                    </div>
                    <a href="<?php echo e(route('schools.show', $sekolah->id)); ?>" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-500 text-center py-4">Belum ada sekolah</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sekolah Terbesar -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Sekolah dengan Siswa Terbanyak</h2>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $sekolahTerbesar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sekolah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900"><?php echo e($sekolah->nama_sekolah); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e(number_format($sekolah->jumlah_siswa)); ?> siswa</p>
                    </div>
                    <a href="<?php echo e(route('schools.show', $sekolah->id)); ?>" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-500 text-center py-4">Belum ada data</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Initialize map
    const map = L.map('dashboard-map').setView([-5.16, 119.40], 12);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Fetch schools data
    fetch('<?php echo e(url("/api/schools")); ?>')
        .then(response => response.json())
        .then(apiResponse => {
            // API returns { success: true, data: [...], count: ... }
            const schools = apiResponse.data || [];
            
            if (schools.length === 0) {
                console.warn('No schools data available');
                return;
            }
            
            schools.forEach(school => {
                L.circleMarker([school.latitude, school.longitude], {
                    radius: 6,
                    fillColor: school.jenis_sekolah === 'SMA' ? '#3b82f6' : 
                               school.jenis_sekolah === 'SMK' ? '#f97316' : '#10b981',
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).bindPopup(`
                    <strong>${school.nama_sekolah}</strong><br>
                    ${school.jenis_sekolah} - ${school.status}<br>
                    <small>${school.alamat}</small>
                `).addTo(map);
            });
            
            console.log(`Successfully loaded ${schools.length} schools on map`);
        })
        .catch(error => console.error('Error loading schools:', error));

    // Adjust map size after a moment
    setTimeout(() => {
        map.invalidateSize();
    }, 500);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\webgis_sekolah\resources\views/dashboard.blade.php ENDPATH**/ ?>