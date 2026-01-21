<!-- Error Notification Modal -->
<?php if(session('error')): ?>
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 animate-in fade-in zoom-in duration-300">
        <!-- Error Icon -->
        <div class="flex justify-center mb-6">
            <div class="relative">
                <div class="absolute inset-0 bg-red-100 rounded-full animate-pulse"></div>
                <div class="relative bg-red-50 rounded-full p-6 flex items-center justify-center">
                    <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Title and Message -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Terjadi Kesalahan</h2>
            <p class="text-gray-600 text-sm leading-relaxed"><?php echo e(session('error')); ?></p>
        </div>

        <!-- Button -->
        <button onclick="closeErrorModal()" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
            Tutup
        </button>
    </div>
</div>

<script>
function closeErrorModal() {
    const modal = document.getElementById('errorModal');
    modal.classList.add('animate-out', 'fade-out', 'zoom-out', 'duration-300');
    setTimeout(() => {
        modal.remove();
    }, 300);
}

// Auto close after 7 seconds
setTimeout(closeErrorModal, 7000);
</script>
<?php endif; ?>
<?php /**PATH C:\projects\webgis_sekolah\resources\views/components/alert-error.blade.php ENDPATH**/ ?>