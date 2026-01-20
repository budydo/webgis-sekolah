

<?php $__env->startSection('title', 'Peta Sekolah'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    #map {
        width: 100%;
        height: 600px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #f0f0f0;
    }
    
    .info-popup {
        font-size: 14px;
    }
    
    .info-popup h3 {
        margin-top: 0;
        color: #2c3e50;
        font-weight: bold;
    }
    
    .info-popup p {
        margin: 6px 0;
        color: #555;
    }
    
    .info-popup strong {
        color: #2c3e50;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800 flex items-center space-x-3">
        <i class="fas fa-map text-blue-600"></i>
        <span>Peta Sekolah Menengah Atas Makassar</span>
    </h2>
    <p class="text-gray-600 mt-2">Visualisasi lokasi seluruh sekolah menengah atas di Kota Makassar</p>
</div>

<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-600">Total Sekolah</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2" id="totalSchools">0</p>
    </div>
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-600">Total Siswa</h3>
        <p class="text-3xl font-bold text-green-600 mt-2" id="totalStudents">0</p>
    </div>
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-600">Sekolah Negeri</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2" id="totalPublic">0</p>
    </div>
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-600">Sekolah Swasta</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2" id="totalPrivate">0</p>
    </div>
</div>

<div class="bg-white shadow-lg rounded-lg p-6 w-full">
    <div id="map" style="width: 100%; height: 600px;"></div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            try {
                // Inisialisasi peta
                const map = L.map('map').setView([-5.16, 119.40], 12);

                // Tambahkan tile layer dari OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(map);

                // Fetch data sekolah dari API
                fetch('/api/schools')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`API returned ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        const schools = data.data;
                        let totalStudents = 0;
                        let totalPublic = 0;
                        let totalPrivate = 0;

                        // Tambahkan marker untuk setiap sekolah
                        schools.forEach(school => {
                            const isPublic = school.nama_sekolah.includes('Negeri');
                            
                            if (isPublic) {
                                totalPublic++;
                            } else {
                                totalPrivate++;
                            }
                            totalStudents += school.jumlah_siswa;

                            // Tentukan warna marker berdasarkan jenis sekolah
                            const markerColor = isPublic ? '#8B5CF6' : '#F97316';
                            
                            // Buat custom HTML icon
                            const customIcon = L.divIcon({
                                className: 'custom-marker',
                                html: `<div style="background-color: ${markerColor}; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">
                                        <i class="fas fa-school"></i>
                                       </div>`,
                                iconSize: [30, 30],
                                iconAnchor: [15, 15],
                                popupAnchor: [0, -15]
                            });

                            // Buat popup dengan informasi sekolah
                            const popupContent = `
                                <div class="info-popup">
                                    <h3>${school.nama_sekolah}</h3>
                                    <p><strong>Alamat:</strong> ${school.alamat}</p>
                                    <p><strong>Kepala Sekolah:</strong> ${school.kepala_sekolah}</p>
                                    <p><strong>Tahun Pembangunan:</strong> ${school.tahun_pembangunan}</p>
                                    <p><strong>Jumlah Siswa:</strong> ${school.jumlah_siswa} siswa</p>
                                    <p><strong>Koordinat:</strong> ${school.latitude.toFixed(4)}, ${school.longitude.toFixed(4)}</p>
                                </div>
                            `;

                            // Tambahkan marker ke peta
                            L.marker([school.latitude, school.longitude], { icon: customIcon })
                                .bindPopup(popupContent)
                                .addTo(map);
                        });

                        // Update statistik
                        document.getElementById('totalSchools').textContent = schools.length;
                        document.getElementById('totalStudents').textContent = totalStudents.toLocaleString('id-ID');
                        document.getElementById('totalPublic').textContent = totalPublic;
                        document.getElementById('totalPrivate').textContent = totalPrivate;
                        console.log('Successfully loaded ' + schools.length + ' schools on map');

                        // Invalidate map size dan invalidate
                        setTimeout(function() {
                            map.invalidateSize();
                        }, 100);
                    })
                    .catch(error => console.error('Error fetching schools:', error));
            } catch (error) {
                console.error('Leaflet error:', error);
            }
        }, 100);
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\webgis_sekolah\resources\views/map/index.blade.php ENDPATH**/ ?>