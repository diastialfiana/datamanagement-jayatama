@extends('layouts.app')

@section('title', 'Upload Dokumen Baru')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Upload Dokumen Baru</h1>
            <p class="text-muted small mb-0">Upload dan kelola dokumen dengan struktur folder yang rapi.</p>
        </div>
        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4">
        <i class="fas fa-exclamation-circle me-1"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf
        
       <div class="row">
    <!-- Left Column: Metadata -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">Metadata Dokumen</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="nama_dokumen" class="form-label">Nama Dokumen <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_dokumen') is-invalid @enderror" 
                        id="nama_dokumen" name="nama_dokumen" value="{{ old('nama_dokumen') }}" 
                        placeholder="Contoh: Kartu Keluarga (KK), KTP, Surat Kontrak" required>
                    @error('nama_dokumen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Tipe Dokumen <span class="text-danger">*</span></label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="Perjanjian" selected>File Kontrak</option>
                        <option value="Lainnya">Dokumen Lainnya</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_arsip" class="form-label">No. Arsip <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_arsip') is-invalid @enderror" 
                            id="no_arsip" name="no_arsip" 
                            value="{{ old('no_arsip') }}" placeholder="Nomor arsip fisik" required>
                        @error('no_arsip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_dokumen" class="form-label">Tanggal Dokumen <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_dokumen') is-invalid @enderror" 
                            id="tanggal_dokumen" name="tanggal_dokumen" value="{{ old('tanggal_dokumen', date('Y-m-d')) }}" required>
                        @error('tanggal_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nip') is-invalid @enderror" 
                            id="nip" name="nip" 
                            value="{{ old('nip') }}" placeholder="NIP Pegawai" required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_dokumen" class="form-label">No. Dokumen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_dokumen') is-invalid @enderror" 
                            id="no_dokumen" name="no_dokumen" 
                            value="{{ old('no_dokumen') }}" placeholder="Nomor surat/dokumen" required>
                        @error('no_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" 
                        id="deskripsi" name="deskripsi" rows="3"
                        placeholder="Jelaskan isi dokumen secara singkat (opsional)">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
        </div>
    </div>

            <!-- Right Column: Upload Area -->
            <div class="col-lg-8">
                <!-- Section: File Perjanjian -->
                <div class="card border-0 shadow-sm mb-4" id="section-agreement">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-file-contract me-2"></i>File Perjanjian Kontrak
                        </h6>
                        <div class="btn-group btn-group-sm" role="group">
                            <input type="radio" class="btn-check" name="agreement_type" id="type_new_hire" value="new_hire" checked>
                            <label class="btn btn-outline-primary" for="type_new_hire">New Hire</label>

                            <input type="radio" class="btn-check" name="agreement_type" id="type_rehire" value="rehire">
                            <label class="btn btn-outline-primary" for="type_rehire">Rehire</label>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-3" id="pills-tab" role="tablist">
                            @foreach(['P1', 'P2', 'P3', 'P4', 'P5'] as $p)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                    id="pills-{{ $p }}-tab" data-bs-toggle="pill" 
                                    data-bs-target="#pills-{{ $p }}" type="button" role="tab">
                                    Folder {{ $p }}
                                </button>
                            </li>
                            @endforeach
                        </ul>
                        
                        <div class="tab-content" id="pills-tabContent">
                            @foreach(['P1', 'P2', 'P3', 'P4', 'P5'] as $p)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pills-{{ $p }}" role="tabpanel">
                                <div class="upload-zone p-4 border rounded bg-light text-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5>Upload File {{ $p }}</h5>
                                    <p class="text-muted small">Drag & drop files here or click to browse</p>
                                    
                                    <div class="input-group mb-2">
                                        <input type="file" name="files_agreement[{{ strtolower($p) }}][]" 
                                            class="form-control" id="file_agreement_{{ strtolower($p) }}" 
                                            multiple accept=".pdf,.jpg,.jpeg,.png">
                                        <button type="button" class="btn btn-outline-primary" onclick="openWebcam('file_agreement_{{ strtolower($p) }}')" title="Ambil Foto">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                    </div>
                                        
                                    <div class="text-start mt-3 file-list-preview" id="preview_{{ strtolower($p) }}">
                                        <!-- Javascript will populate this -->
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Section: Other Files -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-secondary">
                            <i class="fas fa-folder-open me-2"></i>File Lainnya (Pendukung)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="upload-zone p-3 border rounded text-center">
                            <div class="input-group">
                                <input type="file" name="files_other[]" class="form-control" id="files_other" multiple>
                                <button type="button" class="btn btn-outline-secondary" onclick="openWebcam('files_other')" title="Ambil Foto">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                            <p class="text-muted small mt-2 mb-0">Upload dokumen pendukung lainnya (KTP, NPWP, dll)</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-save me-2"></i> Simpan Semua Dokumen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle validation or UI based on category if needed
        const categorySelect = document.getElementById('category');
        const agreementSection = document.getElementById('section-agreement');
        
        // Handling file input preview
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const previewContainer = this.nextElementSibling;
                if(previewContainer && previewContainer.classList.contains('file-list-preview')) {
                    previewContainer.innerHTML = '';
                    if (this.files.length > 0) {
                        const list = document.createElement('ul');
                        list.className = 'list-group list-group-flush small';
                        
                        Array.from(this.files).forEach(file => {
                            const item = document.createElement('li');
                            item.className = 'list-group-item bg-transparent d-flex justify-content-between align-items-center py-1';
                            item.innerHTML = `
                                <span><i class="fas fa-file me-2 text-primary"></i>${file.name}</span>
                                <span class="badge bg-secondary rounded-pill">${formatBytes(file.size)}</span>
                            `;
                            list.appendChild(item);
                        });
                        previewContainer.appendChild(list);
                    }
                }
            });
        });
        
        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }
    });
</script>

<style>
    .upload-zone {
        border: 2px dashed #dee2e6 !important;
        transition: all 0.3s;
    }
    .upload-zone:hover {
        border-color: #4e73df !important;
        background-color: #f8f9fc;
    }
    .nav-tabs .nav-link {
        color: #858796;
    }
    .nav-tabs .nav-link.active {
        color: #4e73df;
        font-weight: bold;
    }
</style>
@endsection

<!-- Webcam Modal Component -->
<x-webcam-modal />