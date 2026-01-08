@extends('layouts.app')

@section('title', 'Preview Dokumen - ' . $document->nama_dokumen)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary font-weight-bold">
                        <i class="fas fa-eye me-2"></i>Preview Dokumen
                    </h5>
                    <div>
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm me-1">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('documents.download', $document->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i> Download
                        </a>
                    </div>
                </div>
                <div class="card-body text-center bg-light">
                    <!-- Preview Container -->
                    <div class="preview-container p-3 border bg-white rounded">
                        @if($document->isImage())
                            <img src="{{ asset('storage/' . $document->file_path) }}" 
                                 alt="{{ $document->nama_dokumen }}" 
                                 class="img-fluid" 
                                 style="max-height: 800px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                        @else
                            <div class="py-5">
                                <i class="fas fa-file-alt fa-5x text-secondary mb-3"></i>
                                <h5 class="text-muted">Preview tidak tersedia untuk tipe file ini.</h5>
                                <p class="mb-3">Silakan download file untuk melihat isinya.</p>
                                <a href="{{ route('documents.download', $document->id) }}" class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i> Download File
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-4 text-start">
                        <h6 class="font-weight-bold">Informasi File:</h6>
                        <table class="table table-sm table-bordered w-auto">
                            <tr>
                                <td class="bg-light">Nama File</td>
                                <td>{{ $document->original_name ?? $document->nama_dokumen }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light">Tipe</td>
                                <td>{{ strtoupper($document->file_type) }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light">Ukuran</td>
                                <td>{{ $document->file_size ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
