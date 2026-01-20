<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'WebGIS Sekolah Makassar'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <style>
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar-active {
            @apply bg-blue-50 border-l-4 border-blue-600 text-blue-600 font-semibold;
        }
        .stat-card {
            @apply bg-white rounded-lg shadow-sm p-6 border border-gray-200;
        }
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar-text {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen bg-gray-50">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar w-64 bg-white border-r border-gray-200 shadow-sm flex flex-col hidden md:flex">
            <!-- Logo/Brand -->
            <div class="p-6 border-gray-200 flex items-center space-x-3 min-h-20 justify-center">
                <i class="fas fa-map text-2xl text-blue-600"></i>
                <div class="sidebar-text">
                    <h1 class="text-lg font-bold text-gray-900">WebGIS</h1>
                    <p class="text-xs text-gray-500">Makassar</p>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto p-4 space-y-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600 <?php echo e(request()->route()->getName() === 'dashboard' ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600' : ''); ?>" title="Dashboard">
                    <i class="fas fa-chart-line text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('schools.index')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600 <?php echo e(request()->route()->getName() === 'schools.index' ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600' : ''); ?>" title="Data Sekolah">
                    <i class="fas fa-list text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Data Sekolah</span>
                </a>

                <a href="<?php echo e(route('schools.create')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600 <?php echo e(request()->route()->getName() === 'schools.create' ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600' : ''); ?>" title="Tambah Sekolah">
                    <i class="fas fa-plus-circle text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Tambah Sekolah</span>
                </a>

                <a href="<?php echo e(url('/map')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600 <?php echo e(request()->is('map') ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600' : ''); ?>" title="Peta Sekolah">
                    <i class="fas fa-map text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Peta Sekolah</span>
                </a>

                <div class="px-4 py-3 text-xs text-gray-500 font-semibold mt-6 mb-2 sidebar-text">INFORMASI</div>

                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600" title="Beranda">
                    <i class="fas fa-home text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Beranda</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600" title="Laporan">
                    <i class="fas fa-file-pdf text-lg flex-shrink-0"></i>
                    <span class="sidebar-text">Laporan</span>
                </a>
            </nav>

            <!-- Footer -->
            <div class="p-4 border-t border-gray-200 sidebar-text">
                <div class="text-xs text-gray-600">
                    <p class="font-semibold">Admin</p>
                    <p class="text-gray-500"><?php echo e(auth()->user()->name ?? 'Administrator'); ?></p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation Bar -->
            <div class="bg-white border-b border-gray-200 shadow-sm">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4 flex-1">
                        <!-- Sidebar Toggle -->
                        <button id="sidebar-toggle" class="hidden md:block text-gray-600 hover:text-blue-600 transition">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Search Bar -->
                        <div class="hidden md:flex flex-1 max-w-md">
                            <div class="relative w-full">
                                <input type="text" placeholder="Search or type command..." class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">⌘ K</span>
                            </div>
                        </div>

                        <!-- Mobile Menu Toggle -->
                        <button id="menu-toggle" class="md:hidden text-gray-600 hover:text-blue-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>

                    <!-- Right Side Icons -->
                    <div class="flex items-center space-x-4">
                        <!-- Dark Mode Toggle -->
                        <button class="text-gray-600 hover:text-gray-900 transition">
                            <i class="fas fa-moon text-lg"></i>
                        </button>

                        <!-- Notifications -->
                        <button class="relative text-gray-600 hover:text-gray-900 transition">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>

                        <!-- User Profile -->
                        <div class="flex items-center space-x-3">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-medium text-gray-900"><?php echo e(auth()->user()->name ?? 'Administrator'); ?></p>
                                <p class="text-xs text-gray-500">Admin</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm cursor-pointer hover:shadow-lg transition" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')">
                                <?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown Menu -->
                <div id="user-dropdown" class="hidden absolute top-20 right-6 bg-white border border-gray-200 rounded-lg shadow-lg py-2 z-50 min-w-max">
                    <button onclick="document.getElementById('logout-modal').classList.remove('hidden')" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center space-x-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>

            <!-- Logout Modal -->
            <div id="logout-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-xl p-6 max-w-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Logout</h3>
                    <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari aplikasi ini?</p>
                    <div class="flex space-x-4">
                        <button onclick="document.getElementById('logout-modal').classList.add('hidden')" class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition">
                            Batal
                        </button>
                        <form action="<?php echo e(url('/logout')); ?>" method="POST" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="flex-1 overflow-auto">
                <?php if(session('success')): ?>
                    <div class="m-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                <?php endif; ?>                <?php if($errors->any()): ?>
                    <div class="m-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                        <p class="font-semibold mb-2 flex items-center space-x-2">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Terjadi Kesalahan:</span>
                        </p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="p-6">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu (Hidden by default) -->
    <div id="mobile-menu" class="fixed inset-0 bg-black bg-opacity-50 hidden md:hidden z-40">
        <div class="w-64 bg-white h-full overflow-y-auto shadow-lg">
            <div class="p-6 border-b border-gray-200 flex items-center space-x-3">
                <i class="fas fa-map text-2xl text-blue-600"></i>
                <div>
                    <h1 class="text-lg font-bold text-gray-900">WebGIS</h1>
                    <p class="text-xs text-gray-500">Makassar</p>
                </div>
            </div>

            <nav class="p-4 space-y-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600">
                    <i class="fas fa-chart-line text-lg"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('schools.index')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600">
                    <i class="fas fa-list text-lg"></i>
                    <span>Data Sekolah</span>
                </a>

                <a href="<?php echo e(route('schools.create')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600">
                    <i class="fas fa-plus-circle text-lg"></i>
                    <span>Tambah Sekolah</span>
                </a>

                <a href="<?php echo e(url('/map')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600">
                    <i class="fas fa-map text-lg"></i>
                    <span>Peta Sekolah</span>
                </a>

                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition text-gray-700 hover:text-blue-600">
                    <i class="fas fa-home text-lg"></i>
                    <span>Beranda</span>
                </a>
            </nav>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        // Mobile Menu Toggle
        document.getElementById('menu-toggle')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        document.getElementById('mobile-menu')?.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });

        // Sidebar Toggle (Desktop)
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            
            // Save preference to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebar-collapsed', isCollapsed);
        });

        // Restore sidebar state on page load
        window.addEventListener('load', function() {
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        });

        // User Dropdown
        document.addEventListener('click', function(e) {
            const userDropdown = document.getElementById('user-dropdown');
            const userButton = e.target.closest('.w-10.h-10');
            
            if (userButton && userButton.querySelector('.text-white')) {
                // This is the user avatar button
                return;
            }
            
            if (!e.target.closest('.w-10.h-10') && !userDropdown.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\projects\webgis_sekolah\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>