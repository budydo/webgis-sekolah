

<?php $__env->startSection('title', 'Data Sekolah'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .search-input::placeholder {
        color: #9ca3af;
    }
    
    .table-row-hover:hover {
        background-color: #f9fafb;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header Section -->
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-4xl font-bold text-gray-900">Daftar Sekolah</h2>
            <p class="text-gray-600 mt-2">Total: <span class="font-semibold text-blue-600"><?php echo e($schools->total()); ?></span> sekolah</p>
        </div>
        <a href="<?php echo e(route('schools.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
            <i class="fas fa-plus"></i>
            <span>Tambah Sekolah</span>
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <form action="<?php echo e(route('schools.index')); ?>" method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Sekolah</label>
            <div class="relative">
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    value="<?php echo e($search); ?>"
                    placeholder="Nama sekolah, alamat, atau kepala sekolah..."
                    class="search-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    onkeyup="this.form.submit()">
                <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
            </div>
        </div>

        <!-- Sort Dropdown -->
        <div>
            <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
            <select 
                id="sort" 
                name="sort" 
                onchange="document.getElementById('filterForm').submit()"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white cursor-pointer transition">
                <option value="newest" <?php echo e($sort === 'newest' ? 'selected' : ''); ?>>Terakhir Ditambahkan</option>
                <option value="oldest" <?php echo e($sort === 'oldest' ? 'selected' : ''); ?>>Paling Lama Ditambahkan</option>
                <option value="name_asc" <?php echo e($sort === 'name_asc' ? 'selected' : ''); ?>>Nama A - Z</option>
                <option value="name_desc" <?php echo e($sort === 'name_desc' ? 'selected' : ''); ?>>Nama Z - A</option>
                <option value="students_asc" <?php echo e($sort === 'students_asc' ? 'selected' : ''); ?>>Jumlah Siswa (Naik)</option>
                <option value="students_desc" <?php echo e($sort === 'students_desc' ? 'selected' : ''); ?>>Jumlah Siswa (Turun)</option>
            </select>
        </div>

        <!-- Reset Button -->
        <div class="flex items-end">
            <?php if($search || $sort !== 'newest'): ?>
                <a href="<?php echo e(route('schools.index')); ?>" class="w-full px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition text-center">
                    <i class="fas fa-redo mr-2"></i>Reset Filter
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Data Table -->
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <?php if($schools->count() > 0): ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Sekolah</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Alamat</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kepala Sekolah</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Jumlah Siswa</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $school): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="table-row-hover border-b border-gray-200 transition duration-150">
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium"><?php echo e(($schools->currentPage() - 1) * 15 + $loop->iteration); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                <div class="flex items-center space-x-3">
                                    <?php if($school->foto && Storage::disk('public')->exists($school->foto)): ?>
                                        <img src="<?php echo e(Storage::url($school->foto)); ?>" alt="Foto <?php echo e($school->nama_sekolah); ?>" class="w-10 h-10 rounded object-cover">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-school text-gray-400"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span><?php echo e($school->nama_sekolah); ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo e(Str::limit($school->alamat, 40)); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($school->kepala_sekolah); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700 text-center font-medium"><?php echo e(number_format($school->jumlah_siswa)); ?></td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center space-x-3">
                                    <a href="<?php echo e(route('schools.edit', $school)); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition" title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>
                                    <a href="<?php echo e(route('schools.show', $school)); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 transition" title="Lihat Detail">
                                        <i class="fas fa-eye text-lg"></i>
                                    </a>
                                    <form action="<?php echo e(route('schools.destroy', $school)); ?>" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Data foto juga akan terhapus.');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition" title="Hapus">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                    <p class="text-gray-500 font-medium">Tidak ada data sekolah</p>
                                    <?php if($search): ?>
                                        <p class="text-gray-400 text-sm mt-1">Coba ubah kata kunci pencarian Anda</p>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <?php echo e($schools->links()); ?>

        </div>
    <?php else: ?>
        <div class="px-6 py-12 text-center">
            <div class="flex flex-col items-center justify-center">
                <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Data Sekolah</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan sekolah baru</p>
                <a href="<?php echo e(route('schools.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i>Tambah Sekolah
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Success Message -->
<?php if(session('success')): ?>
    <div class="fixed bottom-4 right-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-lg" id="successMessage">
        <div class="flex items-center space-x-3">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
            <span class="text-green-700 font-medium"><?php echo e(session('success')); ?></span>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const msg = document.getElementById('successMessage');
            if (msg) {
                msg.style.transition = 'opacity 0.3s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 300);
            }
        }, 4000);
    </script>
<?php endif; ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\webgis_sekolah\resources\views/schools/index.blade.php ENDPATH**/ ?>