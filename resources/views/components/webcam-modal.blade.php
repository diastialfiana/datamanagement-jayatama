<!-- Webcam Modal Component -->
<div class="modal fade" id="webcamModal" tabindex="-1" aria-labelledby="webcamModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="webcamModalLabel">
                    <i class="fas fa-camera me-2"></i>Ambil Foto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="stopWebcam()"></button>
            </div>
            <div class="modal-body p-0 bg-black d-flex justify-content-center align-items-center" style="min-height: 400px; position: relative;">
                <!-- Video Stream -->
                <video id="webcamVideo" autoplay playsinline style="width: 100%; max-height: 500px; transform: scaleX(-1);"></video>
                
                <!-- Capture Canvas (Hidden) -->
                <canvas id="webcamCanvas" style="display: none;"></canvas>
                
                <!-- Image Preview (Initially Hidden) -->
                <img id="webcamPreview" style="display: none; max-width: 100%; max-height: 500px;" alt="Captured Photo">
                
                <!-- Loading Indicator -->
                <div id="cameraLoading" class="position-absolute text-white text-center">
                    <div class="spinner-border text-light mb-2" role="status"></div>
                    <div>Memuat Kamera...</div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <!-- Controls when Camera is Active -->
                <div id="cameraControls">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal" onclick="stopWebcam()">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="button" class="btn btn-primary btn-lg rounded-pill px-4" onclick="takeSnapshot()">
                        <i class="fas fa-camera me-1"></i> Jepret
                    </button>
                </div>
                
                <!-- Controls when Photo is Taken -->
                <div id="previewControls" style="display: none;">
                    <button type="button" class="btn btn-outline-secondary me-2" onclick="retakePhoto()">
                        <i class="fas fa-redo me-1"></i> Ulangi
                    </button>
                    <button type="button" class="btn btn-success btn-lg px-4" onclick="savePhoto()">
                        <i class="fas fa-check me-1"></i> Simpan Foto
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let stream = null;
    let targetInputId = null; // ID of the input field to receive the file
    let activeWebcamModal = null; // Bootstrap modal instance

    // Initialize Modal
    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('webcamModal');
        if(modalEl) {
            activeWebcamModal = new bootstrap.Modal(modalEl);
            
            modalEl.addEventListener('hidden.bs.modal', function () {
                stopWebcam();
            });
        }
    });

    /**
     * Open Webcam Modal
     * @param {string} inputId - ID of the file input element to direct the output to
     */
    function openWebcam(inputId) {
        targetInputId = inputId;
        document.getElementById('cameraLoading').style.display = 'block';
        document.getElementById('webcamVideo').style.display = 'none';
        document.getElementById('webcamPreview').style.display = 'none';
        document.getElementById('cameraControls').style.display = 'none';
        document.getElementById('previewControls').style.display = 'none';
        
        activeWebcamModal.show();
        
        startWebcam();
    }

    async function startWebcam() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    facingMode: "user" 
                }, 
                audio: false 
            });
            
            const video = document.getElementById('webcamVideo');
            video.srcObject = stream;
            
            video.onloadedmetadata = function() {
                document.getElementById('cameraLoading').style.display = 'none';
                document.getElementById('webcamVideo').style.display = 'block';
                document.getElementById('cameraControls').style.display = 'block';
            };
        } catch (err) {
            console.error("Camera error: ", err);
            alert("Gagal mengakses kamera: " + err.message);
            activeWebcamModal.hide();
        }
    }

    function stopWebcam() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
    }

    function takeSnapshot() {
        const video = document.getElementById('webcamVideo');
        const canvas = document.getElementById('webcamCanvas');
        const preview = document.getElementById('webcamPreview');
        
        // Set canvas dimensions to match video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Draw video frame to canvas
        const context = canvas.getContext('2d');
        // Mirror effect fix if needed
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Show preview, hide video
        preview.src = canvas.toDataURL('image/jpeg');
        video.style.display = 'none';
        preview.style.display = 'block';
        
        // Switch controls
        document.getElementById('cameraControls').style.display = 'none';
        document.getElementById('previewControls').style.display = 'block';
    }

    function retakePhoto() {
        document.getElementById('webcamPreview').style.display = 'none';
        document.getElementById('webcamVideo').style.display = 'block';
        document.getElementById('previewControls').style.display = 'none';
        document.getElementById('cameraControls').style.display = 'block';
    }

    function savePhoto() {
        const canvas = document.getElementById('webcamCanvas');
        
        // Convert to Base64
        const base64Data = canvas.toDataURL('image/jpeg', 0.95);
        
        // 1. Update UI (Visual Feedback) via File Input (Optional/Fragile but good for UX)
        // We still do this so the user sees "1 file selected" in the UI list if possible
        canvas.toBlob(function(blob) {
            const fileName = "camera_capture_" + new Date().getTime() + ".jpg";
            const file = new File([blob], fileName, { type: "image/jpeg" });
            addFileToInput(targetInputId, file);
        }, 'image/jpeg', 0.95);

        // 2. Create Hidden Input for Reliable Server Transmission
        // Find the target input to get its name structure
        const targetInput = document.getElementById(targetInputId);
        if (targetInput) {
            const originalName = targetInput.getAttribute('name'); // e.g., files_agreement[p1][]
            
            // Construct hidden input name: webcam_files_agreement[p1][]
            // We just prefix "webcam_" to the valid name
            // If name is files_agreement[p1][], result: webcam_files_agreement[p1][]
            const hiddenInputName = "webcam_" + originalName;
            
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = hiddenInputName;
            hiddenInput.value = base64Data;
            
            // Append to the form
            targetInput.form.appendChild(hiddenInput);
        }

        // Close modal
        activeWebcamModal.hide();
    }

    function addFileToInput(inputId, file) {
        const input = document.getElementById(inputId);
        if (!input) return;

        // Visual update only - actual upload checks hidden inputs
        const dataTransfer = new DataTransfer();
        if (input.multiple) {
            Array.from(input.files).forEach(f => dataTransfer.items.add(f));
        }
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;
        
        // Trigger change for UI preview script
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
</script>
