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
                                                        @else
                                                            <i class="fas fa-file-image text-success fa-lg me-3"></i>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold text-dark small mb-0">{{ $file->original_name }}</div>
                                                            <div class="text-muted small" style="font-size: 0.75rem;">
                                                                {{ $file->formatted_file_size }} • {{ $file->created_at->format('d/m/Y H:i') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <button type="button" class="btn btn-light btn-sm text-info me-1" 
                                                            onclick="openFilePreview('{{ route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
                                                            title="Preview">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('documents.download-file', $file->id) }}" class="btn btn-light btn-sm text-primary" title="Download">
                                                            <i class="fas fa-download"></i>
                                                        </a>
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
                                    onclick="openFilePreview('{{ route('documents.view-file', $file->id) }}', '{{ route('documents.download-file', $file->id) }}', '{{ $file->original_name }}', '{{ $file->file_type }}')"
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
            
            @if($document->files->isEmpty())
             <div class="alert alert-warning">
                 <i class="fas fa-exclamation-triangle me-2"></i> Tidak ada file fisik yang terlampir pada dokumen ini.
             </div>
            @endif
        </div>
    </div>
</div>

<!-- Component Preview Modal -->
<x-file-preview-modal />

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
</style>
@endsection