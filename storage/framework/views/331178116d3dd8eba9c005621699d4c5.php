<!-- Success Notification Modal -->
<?php if(session('success')): ?>
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 animate-in fade-in zoom-in duration-300">
        <!-- Success Icon -->
        <div class="flex justify-center mb-6">
            <div class="relative">
                <div class="absolute inset-0 bg-green-100 rounded-full animate-pulse"></div>
                <div class="relative bg-green-50 rounded-full p-6 flex items-center justify-center">
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Title and Message -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Berhasil!</h2>
            <p class="text-gray-600 text-sm leading-relaxed"><?php echo e(session('success')); ?></p>
        </div>

        <!-- Button -->
        <button onclick="closeSuccessModal()" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
            OK
        </button>
    </div>
</div>

<script>
function closeSuccessModal() {
    const modal = document.getElementById('successModal');
    modal.classList.add('animate-out', 'fade-out', 'zoom-out', 'duration-300');
    setTimeout(() => {
        modal.remove();
    }, 300);
}

// Auto close after 5 seconds
setTimeout(closeSuccessModal, 5000);
</script>
<?php endif; ?>
<?php /**PATH C:\projects\webgis_sekolah\resources\views/components/alert-success.blade.php ENDPATH**/ ?>