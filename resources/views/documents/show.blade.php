@extends('layouts.app')

@section('title', 'Detail Dokumen - ' . $document->nama_dokumen)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary font-weight-bold">
                        <i class="fas fa-file-alt me-2"></i>Detail Dokumen
                    </h5>
                    <div>
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm me-1">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#deleteStaticModal">
                            <i class="fas fa-trash-alt me-1"></i> Hapus
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Metadata -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-gray-800">
                        <i class="fas fa-info-circle me-1"></i>Informasi Dokumen
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Nama Dokumen -->
                    <div class="mb-4">
                        <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">Nama Dokumen</label>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $document->nama_dokumen }}</div>
                    </div>
                    
                    <!-- No. Dokumen -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">No. Dokumen</label>
                            <div class="h6 mb-0 text-gray-800">{{ $document->no_dokumen ?: '-' }}</div>
                        </div>
                    </div>
                    
                    <!-- No. Arsip & NIP -->
                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">No. Arsip</label>
                            <div class="h6 mb-0 text-gray-800">{{ $document->no_arsip ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">NIP</label>
                            <div class="h6 mb-0 text-gray-800">{{ $document->nip ?: '-' }}</div>
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">Deskripsi</label>
                        <p class="mb-0 text-gray-600 small">{{ $document->deskripsi }}</p>
                    </div>
                    
                    <!-- Tanggal Dokumen -->
                    <div class="mb-4">
                        <label class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tanggal Dokumen</label>
                        <div class="h6 mb-0 text-gray-800">
                            {{ \Carbon\Carbon::parse($document->tanggal_dokumen)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    
                    <hr>
                    <div class="mt-3">
                        <div class="d-grid gap-2">
                            <a href="{{ route('documents.download-zip', $document) }}" class="btn btn-primary">
                                <i class="fas fa-file-archive me-2"></i> Download All (ZIP)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Files -->
        <div class="col-lg-8">
            @php
                $agreementFiles = $document->files->where('category', 'agreement');
                $otherFiles = $document->files->where('category', 'other');
                $agreementGroups = $agreementFiles->groupBy('agreement_type');
            @endphp

            <!-- Agreement Files Section -->
            @if($agreementFiles->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-primary">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-contract me-2"></i>File Perjanjian
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" id="agreementTab" role="tablist">
                        @foreach($agreementGroups as $type => $files)
                        <li class="nav-item">
                            <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                id="{{ $type }}-tab" data-bs-toggle="tab" 
                                data-bs-target="#{{ $type }}" type="button" role="tab">
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </button>
                        </li>
                        @endforeach
                    </ul>
                    
                    <div class="tab-content" id="agreementTabContent">
                        @foreach($agreementGroups as $type => $files)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $type }}" role="tabpanel">
                            @php
                                $subFolders = $files->groupBy('sub_folder');
                            @endphp
                            
                            <div class="accordion" id="accordion{{ $type }}">
                                @foreach($subFolders as $folder => $folderFiles)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $type }}{{ $folder }}">
                                        <button class="accordion-button {{ !$loop->first ? 'collapsed' : '' }}" type="button" 
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $type }}{{ $folder }}">
                                            <i class="fas fa-folder text-warning me-2"></i> Folder {{ strtoupper($folder) }}
                                            <span class="badge bg-secondary ms-2">{{ $folderFiles->count() }} file</span>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $type }}{{ $folder }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" 
                                        data-bs-parent="#accordion{{ $type }}">
                                        <div class="accordion-body p-0">
                                            <div class="list-group list-group-flush">
                                                @foreach($folderFiles as $file)
                                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        @if($file->isPdf())
                                                            <i class="fas fa-file-pdf text-danger fa-lg me-3"></i>
                                                        @elseif($file->isImage())
                                                            <i class="fas fa-file-image text-success fa-lg me-3"></i>
                                                        @else
                                                            <i class="fas fa-file text-secondary fa-lg me-3"></i>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold text-dark small mb-0">
                                                                {{ $file->original_name }}
                                                                @if(stripos($file->original_name, 'webcam') !== false || stripos($file->original_name, 'camera') !== false)
                                                                    <span class="badge bg-info ms-1">Webcam</span>
                                                                @endif
                                                            </div>
                                                            <div class="text-muted small" style="font-size: 0.75rem;">
                                                                {{ $file->formatted_file_size }} • {{ $file->created_at->format('d/m/Y H:i') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        @if($file->file_exists)
                                                            <button type="button" class="btn btn-light btn-sm text-info me-1" 
                                                                onclick="openFilePreview('{{ $file->isImage() ? asset('storage/' . $file->file_path) : route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
                                                                title="Preview">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <a href="{{ route('documents.download-file', $file->id) }}" class="btn btn-light btn-sm text-primary" title="Download">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @else
                                                            <button type="button" class="btn btn-light btn-sm text-secondary me-1" disabled title="File tidak tersedia">
                                                                <i class="fas fa-eye-slash"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-light btn-sm text-secondary" disabled title="File tidak tersedia">
                                                                <i class="fas fa-download"></i>
                                                            </button>
                                                            <!-- Debug button -->
                                                            <button type="button" class="btn btn-warning btn-sm" 
                                                                onclick="checkFileStatus('{{ $file->id }}', '{{ $file->file_path }}')"
                                                                title="Debug File">
                                                                <i class="fas fa-bug"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Other Files Section -->
            @if($otherFiles->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-secondary">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-folder-open me-2"></i>File Lainnya
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($otherFiles as $file)
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file text-secondary fa-lg me-3"></i>
                                <div>
                                    <div class="fw-bold text-dark small mb-0">{{ $file->original_name }}</div>
                                    <div class="text-muted small" style="font-size: 0.75rem;">
                                        {{ $file->formatted_file_size }} • {{ $file->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn btn-light btn-sm text-info me-1" 
                                    onclick="openFilePreview('{{ $file->isImage() ? asset('storage/' . $file->file_path) : route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
                                    title="Preview">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('documents.download-file', $file->id) }}" class="btn btn-light btn-sm text-primary">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            @if($document->files->count() === 0)
             <div class="alert alert-warning">
                 <i class="fas fa-exclamation-triangle me-2"></i> Tidak ada file fisik yang terlampir pada dokumen ini.
             </div>
            @endif
        </div>
    </div>
</div>

<!-- Component Preview Modal -->
<x-file-preview-modal />

<!-- ===================== REDESIGNED DELETE MODAL ONLY ===================== -->
@if(auth()->user()->isSuperAdmin())
<div class="modal fade" id="deleteStaticModal" tabindex="-1" aria-labelledby="deleteStaticModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background: white; border-top: 4px solid #e74c3c; border-radius: 12px; overflow: hidden;">
            <!-- Modal Header dengan gradient merah -->
            <div class="modal-header border-0" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                <h5 class="modal-title fw-bold text-white" id="deleteStaticModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Penghapusan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body - Base Putih dengan font gelap -->
            <div class="modal-body p-4 text-center" style="background-color: white;">
                <!-- Warning Icon dengan circle merah -->
                <div class="warning-icon-container mb-3">
                    <div class="circle-icon" style="
                        width: 80px;
                        height: 80px;
                        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
                        margin-bottom: 1rem;
                    ">
                        <i class="fas fa-trash-alt text-white fa-2x"></i>
                    </div>
                </div>
                
                <!-- Pesan Konfirmasi -->
                <h5 class="mb-2" style="color: #2c3e50; font-weight: 600; font-size: 1.25rem;">
                    Hapus Dokumen Permanen?
                </h5>
                
                <p class="mb-3" style="color: #7f8c8d; line-height: 1.5;">
                    Anda akan menghapus dokumen:
                </p>
                
                <!-- Nama Dokumen yang akan dihapus -->
                <div class="document-name-box mb-4 p-3" style="
                    background-color: #fff8e1;
                    border: 2px solid #f39c12;
                    border-radius: 8px;
                    border-left: 4px solid #f39c12;
                ">
                    <strong style="color: #e74c3c; font-size: 1.1rem;">
                        <i class="fas fa-file-alt me-2"></i>"{{ $document->nama_dokumen }}"
                    </strong>
                </div>
                
                <!-- Warning Alert dengan border kiri merah -->
                <div class="alert border-0 mb-4" style="
                    background-color: #fdeaea;
                    border-left: 4px solid #e74c3c;
                    color: #c0392b;
                    text-align: left;
                    border-radius: 0 6px 6px 0;
                ">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-skull-crossbones me-2 mt-1" style="color: #e74c3c;"></i>
                        <div>
                            <strong>PERINGATAN!</strong>
                            <p class="mb-0 small" style="color: #c0392b;">
                                Semua file terkait dokumen ini akan dihapus dari server dan <u>tidak dapat dikembalikan</u>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer dengan button merah/kuning -->
            <div class="modal-footer border-top border-light justify-content-center pb-4 pt-3" style="background-color: #f8f9fa;">
                <!-- Button Batal (Kuning) -->
                <button type="button" class="btn btn-lg px-4 me-2" data-bs-dismiss="modal" 
                    style="
                        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
                        border: none;
                        color: white;
                        font-weight: 500;
                        min-width: 120px;
                        border-radius: 6px;
                    ">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                
                <!-- Button Hapus (Merah) -->
                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-lg px-4 fw-bold" 
                        style="
                            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
                            border: none;
                            color: white;
                            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
                            min-width: 120px;
                            border-radius: 6px;
                            transition: all 0.2s ease;
                        "
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(231, 76, 60, 0.5)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(231, 76, 60, 0.4)';"
                        onmousedown="this.style.transform='scale(0.98)';"
                        onmouseup="this.style.transform='translateY(-2px)';">
                        <i class="fas fa-trash-alt me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
<!-- ===================== END REDESIGNED DELETE MODAL ===================== -->

<style>
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fc;
        color: #4e73df;
    }
    .text-xs {
        font-size: .7rem;
    }
    .border-bottom-primary {
        border-bottom: 3px solid #4e73df !important;
    }
    .border-bottom-secondary {
        border-bottom: 3px solid #858796 !important;
    }
    .modal-body {
        background-color: #525659; /* Standard PDF viewer background color */
    }
    
    /* Animasi untuk modal delete yang baru */
    #deleteStaticModal .modal-content {
        animation: modalSlideIn 0.3s ease-out;
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* Hover effects untuk buttons */
    .modal-footer .btn {
        transition: all 0.2s ease;
    }
    
    /* Icon animation */
    .circle-icon {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(231, 76, 60, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(231, 76, 60, 0);
        }
    }
</style>
</style>

<script>
// Debug function untuk cek status file
function checkFileStatus(fileId, filePath) {
    fetch(`/api/check-file/${fileId}`)
        .then(response => response.json())
        .then(data => {
            alert(`Status File:\n\n` +
                  `ID: ${data.id}\n` +
                  `Nama: ${data.original_name}\n` +
                  `Path: ${data.file_path}\n` +
                  `Exists in Storage: ${data.exists ? 'YA' : 'TIDAK'}\n` +
                  `Full Path: ${data.full_path || 'N/A'}\n` +
                  `URL: ${data.url || 'N/A'}`);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memeriksa status file');
        });
}
</script>
@endsection