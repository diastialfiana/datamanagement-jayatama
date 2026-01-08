<!-- resources/views/components/delete-modal.blade.php -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-bottom-0">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="fas fa-trash-alt me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-exclamation-circle text-danger fa-4x mb-3 animate__animated animate__pulse animate__infinite"></i>
                </div>
                <h5 class="mb-2">Apakah Anda yakin?</h5>
                <p class="text-muted mb-4">
                    Anda akan menghapus dokumen: <br>
                    <span class="fw-bold text-dark" id="deleteModalItemName">Doc Name</span>
                </p>
                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 d-flex align-items-center justify-content-center">
                    <i class="fas fa-triangle-exclamation text-warning me-2"></i>
                    <small class="text-warning-emphasis fw-semibold">Tindakan ini tidak dapat dibatalkan!</small>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light justify-content-center pb-4">
                <button type="button" class="btn btn-secondary px-4 me-2" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form id="deleteModalForm" action="" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fas fa-trash-alt me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Konfirmasi Hapus Dokumen
     * Global Function - Single Instance
     * 
     * @param {string} actionUrl - URL action untuk form delete
     * @param {string} itemName - Nama dokumen yang akan dihapus
     */
    function confirmDelete(actionUrl, itemName) {
        // 1. Ambil elemen modal & form
        const form = document.getElementById('deleteModalForm');
        const nameDisplay = document.getElementById('deleteModalItemName');
        const modalEl = document.getElementById('deleteModal');

        // 2. Validasi elemen (Prevent Console Error)
        if (!form || !nameDisplay || !modalEl) return;

        // 3. Set Data ke Modal
        form.action = actionUrl;
        nameDisplay.textContent = itemName;

        // 4. Buka Modal dengan Bootstrap 5 Native API
        // appendTo body not required since it's already in layout, usually
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
</script>