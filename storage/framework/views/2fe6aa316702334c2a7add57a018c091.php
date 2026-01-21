<!-- Validation Errors Modal -->
<?php if($errors->any()): ?>
<div id="validationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 animate-in fade-in zoom-in duration-300">
        <!-- Warning Icon -->
        <div class="flex justify-center mb-6">
            <div class="relative">
                <div class="absolute inset-0 bg-yellow-100 rounded-full animate-pulse"></div>
                <div class="relative bg-yellow-50 rounded-full p-6 flex items-center justify-center">
                    <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M6.343 17.657l1.414-1.414m4.242 4.242l1.414-1.414m4.242-4.242l1.414 1.414M6.343 6.343l1.414 1.414m0 4.242l-1.414 1.414M4.5 12a7.5 7.5 0 1115 0 7.5 7.5 0 01-15 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Title and Message -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Validasi Error</h2>
            <p class="text-gray-600 text-sm mb-4">Mohon periksa kembali data yang Anda masukkan:</p>
        </div>

        <!-- Error List -->
        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6 max-h-48 overflow-y-auto">
            <ul class="space-y-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="text-red-700 text-sm flex items-start">
                    <svg class="w-4 h-4 mr-2 mt-0.5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo e($error); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

        <!-- Button -->
        <button onclick="closeValidationModal()" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
            Perbaiki Data
        </button>
    </div>
</div>

<script>
function closeValidationModal() {
    const modal = document.getElementById('validationModal');
    modal.classList.add('animate-out', 'fade-out', 'zoom-out', 'duration-300');
    setTimeout(() => {
        modal.remove();
    }, 300);
}
</script>
<?php endif; ?>
<?php /**PATH C:\projects\webgis_sekolah\resources\views/components/alert-validation.blade.php ENDPATH**/ ?>