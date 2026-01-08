@extends('layouts.app')

@section('title', 'Edit Dokumen')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Dokumen</h1>
            <p class="text-muted small mb-0">Update metadata dan kelola file dokumen.</p>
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

    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf
        @method('PUT')
        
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
                        id="nama_dokumen" name="nama_dokumen" value="{{ old('nama_dokumen', $document->nama_dokumen) }}" 
                        required>
                    @error('nama_dokumen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Tipe Dokumen <span class="text-danger">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                        <option value="Kontrak" {{ old('category', $document->category ?? 'Kontrak') == 'Kontrak' ? 'selected' : '' }}>File Kontrak</option>
                        <option value="Lainnya" {{ old('category', $document->category ?? '') == 'Lainnya' ? 'selected' : '' }}>Dokumen Lainnya</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_arsip" class="form-label">No. Arsip <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_arsip') is-invalid @enderror" 
                            id="no_arsip" name="no_arsip" 
                            value="{{ old('no_arsip', $document->no_arsip) }}" required>
                        @error('no_arsip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_dokumen" class="form-label">Tanggal Dokumen <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_dokumen') is-invalid @enderror" 
                            id="tanggal_dokumen" name="tanggal_dokumen" 
                            value="{{ old('tanggal_dokumen', $document->tanggal_dokumen ? date('Y-m-d', strtotime($document->tanggal_dokumen)) : '') }}" required>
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
                            value="{{ old('nip', $document->nip) }}" required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_dokumen" class="form-label">No. Dokumen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_dokumen') is-invalid @enderror" 
                            id="no_dokumen" name="no_dokumen" 
                            value="{{ old('no_dokumen', $document->no_dokumen) }}" required>
                        @error('no_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" 
                        id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $document->deskripsi) }}</textarea>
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
                            <i class="fas fa-file-contract me-2"></i>File Perjanjian
                        </h6>
                        <div class="btn-group btn-group-sm" role="group">
                            @php
                                $currentType = old('agreement_type');
                                if(!$currentType) {
                                    // Try to detect existing type if any
                                    $firstAgreement = $document->files->where('category', 'agreement')->first();
                                    $currentType = $firstAgreement ? $firstAgreement->agreement_type : 'new_hire';
                                }
                            @endphp
                            <input type="radio" class="btn-check" name="agreement_type" id="type_new_hire" value="new_hire" {{ $currentType == 'new_hire' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="type_new_hire">New Hire</label>

                            <input type="radio" class="btn-check" name="agreement_type" id="type_rehire" value="rehire" {{ $currentType == 'rehire' ? 'checked' : '' }}>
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
                            @php
                                $agreementFiles = $document->files->where('category', 'agreement');
                            @endphp
                            
                            @foreach(['P1', 'P2', 'P3', 'P4', 'P5'] as $p)
                                @php
                                    $subFolderFiles = $agreementFiles->where('sub_folder', strtolower($p));
                                @endphp
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pills-{{ $p }}" role="tabpanel">
                                <!-- Existing Files -->
                                @if($subFolderFiles->count() > 0)
                                <div class="mb-3">
                                    <label class="small text-muted fw-bold mb-2">File Tersimpan:</label>
                                    <div class="list-group">
                                        @foreach($subFolderFiles as $file)
                                        <div class="list-group-item d-flex justify-content-between align-items-center p-2" id="file-row-{{ $file->id }}">
                                            <div class="d-flex align-items-center text-truncate">
                                                <i class="fas fa-{{ $file->isPdf() ? 'file-pdf text-danger' : 'file-image text-success' }} me-2"></i>
                                                <small class="text-truncate" style="max-width: 250px;" title="{{ $file->original_name }}">
                                                    {{ $file->original_name }}
                                                </small>
                                                <span class="badge bg-light text-dark ms-2">{{ $file->agreement_type }}</span>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-link text-info p-0 me-2" 
                                                    onclick="openFilePreview('{{ route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
                                                    title="Preview">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="{{ route('documents.download-file', $file->id) }}" class="btn btn-sm btn-link text-primary p-0 me-2" title="Download">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0" 
                                                    onclick="deleteFile({{ $file->id }})" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div class="upload-zone p-4 border rounded bg-light text-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5>Upload ke {{ $p }}</h5>
                                    
                                    <div class="input-group mb-2">
                                        <input type="file" name="files_agreement[{{ strtolower($p) }}][]" 
                                            class="form-control" id="file_agreement_{{ strtolower($p) }}" 
                                            multiple accept=".pdf,.jpg,.jpeg,.png">
                                        <button type="button" class="btn btn-outline-primary" onclick="openWebcam('file_agreement_{{ strtolower($p) }}')" title="Ambil Foto">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                    </div>
                                        
                                    <div class="text-start mt-3 file-list-preview"></div>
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
                        @php
                            $otherFiles = $document->files->where('category', 'other');
                        @endphp
                        
                        @if($otherFiles->count() > 0)
                        <div class="mb-3">
                            <label class="small text-muted fw-bold mb-2">File Tersimpan:</label>
                            <div class="list-group mb-3">
                                @foreach($otherFiles as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center p-2" id="file-row-{{ $file->id }}">
                                    <div class="d-flex align-items-center text-truncate">
                                        <i class="fas fa-file me-2 text-secondary"></i>
                                        <small class="text-truncate" style="max-width: 300px;">{{ $file->original_name }}</small>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-link text-info p-0 me-2" 
                                            onclick="openFilePreview('{{ route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
                                            title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('documents.download-file', $file->id) }}" class="btn btn-sm btn-link text-primary p-0 me-2">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="deleteFile({{ $file->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="upload-zone p-3 border rounded text-center">
                            <div class="input-group">
                                <input type="file" name="files_other[]" class="form-control" id="files_other" multiple>
                                <button type="button" class="btn btn-outline-secondary" onclick="openWebcam('files_other')" title="Ambil Foto">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                            <p class="text-muted small mt-2 mb-0">Upload dokumen pendukung lainnya</p>
                            <div class="text-start mt-2 file-list-preview"></div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark">
                            <i class="fas fa-save me-2"></i> Update Dokumen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handling file input preview
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const previewContainer = this.nextElementSibling || this.parentElement.querySelector('.file-list-preview');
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

    function deleteFile(fileId) {
        if(confirm('Apakah Anda yakin ingin menghapus file ini secara permanen?')) {
            // Using fetch API to delete
            fetch(`{{ url('documents/file') }}/${fileId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Remove row
                    const row = document.getElementById(`file-row-${fileId}`);
                    if(row) row.remove();
                    // Optional: Show toast
                    alert('File berhasil dihapus');
                } else {
                    alert('Gagal menghapus file: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus file');
            });
        }
    }
</script>

<style>
    .upload-zone {
        border: 2px dashed #dee2e6 !important;
        transition: all 0.3s;
    }
    .upload-zone:hover {
        border-color: #f6c23e !important; /* Warning color for edit mode */
        background-color: #fffbf2;
    }
    .nav-tabs .nav-link {
        color: #858796;
    }
    .nav-tabs .nav-link.active {
        color: #f6c23e; /* Warning color */
        font-weight: bold;
        border-bottom-color: white;
    }
</style>
@endsection