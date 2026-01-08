@extends('layouts.app')

@section('title', 'Manajemen Dokumen')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-folder-open me-2"></i>Manajemen Dokumen
                        </h5>
                        <div class="d-flex align-items-center">
                            @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('documents.create') }}" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-plus me-1"></i> Dokumen Baru
                            </a>
                            @endif
                            <a href="{{ route('documents.download-all-zip', request()->query()) }}" class="btn btn-primary btn-sm me-1">
                                <i class="fas fa-file-archive me-1"></i> Download All (ZIP)
                            </a>
                            <a href="{{ route('documents.export', request()->query()) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel me-1"></i> Export Excel
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Search Box -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <form action="{{ route('documents.index') }}" method="GET" id="filterForm">
                                        <div class="row g-3">
                                            <div class="col-md-12 mb-2">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0">
                                                        <i class="fas fa-search text-muted"></i>
                                                    </span>
                                                    <input type="text" class="form-control border-start-0" 
                                                           name="search" placeholder="Cari dokumen..."
                                                           value="{{ request('search') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                                <label class="form-label small text-muted">Dari Tanggal</label>
                                                <input type="date" class="form-control form-control-sm" name="start_date" value="{{ request('start_date') }}">
                                            </div>
                                            
                                            <div class="col-md-3">
                                                <label class="form-label small text-muted">Sampai Tanggal</label>
                                                <input type="date" class="form-control form-control-sm" name="end_date" value="{{ request('end_date') }}">
                                            </div>
                                            
                                            <div class="col-md-3">
                                                <label class="form-label small text-muted">Tipe Dokumen</label>
                                                <select class="form-select form-select-sm" name="category">
                                                    <option value="">Semua</option>
                                                    <option value="Perjanjian" {{ request('category') == 'Perjanjian' ? 'selected' : '' }}>Perjanjian</option>
                                                    <option value="Lainnya" {{ request('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label small text-muted">Urutkan</label>
                                                <div class="input-group input-group-sm">
                                                    <select class="form-select" name="sort_by">
                                                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Waktu Upload</option>
                                                        <option value="tanggal_dokumen" {{ request('sort_by') == 'tanggal_dokumen' ? 'selected' : '' }}>Tgl Dokumen</option>
                                                    </select>
                                                    <select class="form-select" name="sort_order" style="max-width: 80px;">
                                                        <option value="desc" {{ request('sort_order', 'desc') == 'desc' ? 'selected' : '' }}>Desc</option>
                                                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Asc</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12 d-flex justify-content-end gap-2 mt-3">
                                                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">
                                                    <i class="fas fa-redo me-1"></i> Reset
                                                </a>
                                                <button type="submit" class="btn btn-primary btn-sm px-4">
                                                    <i class="fas fa-filter me-1"></i> Terapkan Filter
                                                </button>
                                            </div>
                                        </div>
                                        
                                        @if(request()->anyFilled(['search', 'start_date', 'end_date', 'category', 'sort_by']))
                                        <div class="mt-3">
                                            <span class="badge bg-info">
                                                <i class="fas fa-filter me-1"></i> Filter Aktif
                                            </span>
                                        </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Documents Table -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center ps-4" width="50">NO</th>
                                            <th>NAMA DOKUMEN</th>
                                            <th class="text-center">NO. ARSIP</th>
                                            <th class="text-center">NIP</th>
                                            <th class="text-center">NO. DOKUMEN</th>
                                            <th class="text-center">TGL. DOKUMEN</th>
                                            <th class="text-center">TIPE</th>
                                            <th class="text-center" width="220">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($documents as $doc)
                                        <tr class="align-middle">
                                            <td class="text-center ps-4">
                                                <span class="badge bg-light text-dark">
                                                    {{ ($documents->currentPage() - 1) * $documents->perPage() + $loop->iteration }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($doc->isPdf())
                                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                                    @else
                                                        <i class="fas fa-file-image text-success me-2"></i>
                                                    @endif
                                                    <div>
                                                        <strong class="d-block">{{ $doc->nama_dokumen }}</strong>
                                                        <small class="text-muted">{{ Str::limit($doc->deskripsi, 40) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($doc->no_arsip)
                                                    <span class="badge bg-info">{{ $doc->no_arsip }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($doc->nip)
                                                    <code>{{ $doc->nip }}</code>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($doc->no_dokumen)
                                                    <small>{{ $doc->no_dokumen }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $tanggal = \Carbon\Carbon::parse($doc->tanggal_dokumen);
                                                @endphp
                                                <small>{{ $tanggal->format('d/m/Y') }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ $doc->isPdf() ? 'danger' : 'success' }}">
                                                    {{ strtoupper($doc->file_type) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('documents.show', $doc) }}" 
                                                           class="btn btn-outline-info btn-sm" 
                                                           title="Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        @if(auth()->user()->isSuperAdmin())
                                                        <a href="{{ route('documents.edit', $doc) }}" 
                                                           class="btn btn-outline-primary btn-sm" 
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-outline-danger btn-sm" 
                                                                title="Hapus"
                                                                onclick="confirmDelete({{ $doc->id }}, '{{ $doc->nama_dokumen }}')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="{{ auth()->user()->isSuperAdmin() ? 9 : 8 }}" class="text-center py-5">
                                                <div class="py-5">
                                                    <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Belum ada dokumen</h5>
                                                    <p class="text-muted mb-4">
                                                        @if(request('search'))
                                                            Tidak ditemukan dokumen dengan kata kunci "{{ request('search') }}"
                                                        @else
                                                            Belum ada dokumen yang diupload
                                                        @endif
                                                    </p>
                                                    @if(auth()->user()->isSuperAdmin() && !request('search'))
                                                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                                                        <i class="fas fa-plus me-1"></i> Upload Dokumen Pertama
                                                    </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="card-footer border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            Menampilkan {{ $documents->firstItem() ?? 0 }} - {{ $documents->lastItem() ?? 0 }} dari {{ $documents->total() }} dokumen
                                        </small>
                                    </div>
                                    <div>
                                        @if($documents->hasPages())
                                            {{ $documents->withQueryString()->links() }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus dokumen <strong id="documentName"></strong>?</p>
                <p class="text-danger mb-0">
                    <small><i class="fas fa-info-circle me-1"></i>Data yang dihapus tidak dapat dikembalikan.</small>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #495057;
        border-bottom-width: 2px;
    }
    
    .table td {
        vertical-align: middle;
        font-size: 0.9rem;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    
    .bg-gradient-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%) !important;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
    
    /* Custom styles for button spacing */
    .d-flex.gap-2 > * {
        margin: 0;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        border-radius: 0.375rem;
        min-width: 36px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-sm i {
        font-size: 0.875rem;
    }
</style>

<script>
    function confirmDelete(id, name) {
        document.getElementById('documentName').textContent = name;
        document.getElementById('deleteForm').action = `/documents/${id}`;
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
    
    // Auto focus search input
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput && !searchInput.value) {
            searchInput.focus();
        }
    });
</script>
@endsection