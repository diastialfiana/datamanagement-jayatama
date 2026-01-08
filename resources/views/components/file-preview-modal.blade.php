<!-- File Preview Modal Component -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content text-center h-100">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-truncate" id="filePreviewModalLabel" style="max-width: 80%;">
                    <i class="fas fa-eye me-2 text-primary"></i> <span id="previewFileName">Nama File</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark d-flex justify-content-center align-items-center" style="min-height: 70vh; position: relative;">
                
                <!-- Loading Indicator -->
                <div id="previewLoading" class="text-white">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted small">Memuat file...</div>
                </div>

                <!-- Image Preview -->
                <img id="previewImage" src="" class="img-fluid" style="display: none; max-height: 80vh;" alt="File Preview">

                <!-- PDF Preview -->
                <iframe id="previewPdf" src="" style="display: none; width: 100%; height: 80vh; border: none;"></iframe>

                <!-- Unsupported / Download Only Preview -->
                <div id="previewFallback" style="display: none;" class="text-white text-center p-5">
                    <div class="mb-3">
                        <i class="fas fa-file-download fa-5x text-secondary"></i>
                    </div>
                    <h5>Preview tidak tersedia untuk tipe file ini.</h5>
                    <p class="text-muted">Silakan download file untuk melihat isinya.</p>
                </div>

            </div>
            <div class="modal-footer justify-content-between bg-light">
                <div class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i> <span id="previewFileType">-</span>
                </div>
                <div>
                     <a href="#" id="previewDownloadBtn" class="btn btn-primary">
                        <i class="fas fa-download me-1"></i> Download File
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let activePreviewModal = null;
    let previewLoadingTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('filePreviewModal');
        if(modalEl) {
            activePreviewModal = new bootstrap.Modal(modalEl);
            
            // Cleanup timeout when modal is hidden
            modalEl.addEventListener('hidden.bs.modal', function () {
                if(previewLoadingTimeout) {
                    clearTimeout(previewLoadingTimeout);
                    previewLoadingTimeout = null;
                }
                document.getElementById('previewPdf').src = "";
                document.getElementById('previewImage').src = "";
            });
        }
    });

    /**
     * Determine fallback timeout based on file type
     * PDF might take longer to initialize iframe
     */
    function setPreviewLoadingTimeout(loadingEl) {
        if (previewLoadingTimeout) clearTimeout(previewLoadingTimeout);
        
        // Force hide loading after 1.5s max if events fail
        previewLoadingTimeout = setTimeout(() => {
            if (loadingEl.style.display !== 'none') {
                loadingEl.style.display = 'none';
            }
        }, 1000); 
    }

    /**
     * Open File Preview Modal
     * @param {string} viewUrl - URL to inline view/stream the file
     * @param {string} downloadUrl - URL to download the file
     * @param {string} fileName - Name of the file
     * @param {string} mimeType - Extension or Mime of file to determine viewer
     */
    function openFilePreview(viewUrl, downloadUrl, fileName, mimeType) {
        // Reset State
        document.getElementById('previewFileName').textContent = fileName;
        document.getElementById('previewDownloadBtn').href = downloadUrl;
        document.getElementById('previewFileType').textContent = mimeType ? mimeType.toUpperCase() : 'UNKNOWN';
        
        const loading = document.getElementById('previewLoading');
        const img = document.getElementById('previewImage');
        const pdf = document.getElementById('previewPdf');
        const fallback = document.getElementById('previewFallback');
        
        loading.style.display = 'block';
        img.style.display = 'none';
        pdf.style.display = 'none';
        fallback.style.display = 'none';
        
        activePreviewModal.show();

        // Determine View Type
        const ext = mimeType.toLowerCase();
        
        // Start fallback timer
        setPreviewLoadingTimeout(loading);

        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
            img.src = viewUrl;
            img.onload = function() {
                loading.style.display = 'none';
                img.style.display = 'block';
                if(previewLoadingTimeout) clearTimeout(previewLoadingTimeout);
            };
            img.onerror = function() {
                loading.style.display = 'none';
                fallback.style.display = 'block';
                if(previewLoadingTimeout) clearTimeout(previewLoadingTimeout);
            };
        } else if (ext === 'pdf') {
            pdf.src = viewUrl;
            // iframe onload is tricky across browsers but usually robust enough
            pdf.onload = function() {
                loading.style.display = 'none';
                if(previewLoadingTimeout) clearTimeout(previewLoadingTimeout);
            };
            // For PDF, we show the iframe immediately but keep loading on top via z-index or just show it
            // because pdf viewer inside iframe has its own loader.
            // However, user wants "Memuat file..." to disappear reliable.
            // We rely on the timeout fallback for PDF mostly.
            pdf.style.display = 'block';
            
        } else {
            loading.style.display = 'none';
            fallback.style.display = 'block';
            if(previewLoadingTimeout) clearTimeout(previewLoadingTimeout);
        }
    }
</script>
