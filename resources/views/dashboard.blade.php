@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark">Dashboard</h1>
            <p class="text-muted mb-0">Overview sistem manajemen dokumen</p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('dashboard') }}" method="GET">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" 
                                   name="search" 
                                   placeholder="Cari dokumen terbaru (nama, no arsip, NIP, deskripsi)..."
                                   value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(request('search'))
    <div class="alert alert-info mb-4">
        <i class="fas fa-filter me-2"></i>
        Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
        <a href="{{ route('dashboard') }}" class="float-end">Hapus filter</a>
    </div>
    @endif

    @if(auth()->user()->isSuperAdmin())
    <div class="alert alert-success mb-4">
        <i class="fas fa-user-shield me-2"></i> 
        Anda login sebagai <strong>Super Admin</strong>. Anda memiliki akses penuh ke semua fitur.
    </div>
    @else
    <div class="alert alert-info mb-4">
        <i class="fas fa-user me-2"></i> 
        Anda login sebagai <strong>Staff</strong>. Anda dapat melihat semua dokumen.
    </div>
    @endif

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted mb-1">Total Dokumen</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalDocuments }}</h2>
                        </div>
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-1"></i> Lihat Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted mb-1">Dokumen PDF</h6>
                            <h2 class="mb-0 fw-bold">{{ $pdfCount }}</h2>
                        </div>
                        <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="fas fa-file-pdf fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($totalDocuments > 0)
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ ($pdfCount / $totalDocuments) * 100 }}%">
                            </div>
                        </div>
                        <small class="text-muted">{{ number_format(($pdfCount / $totalDocuments) * 100, 1) }}% dari total</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted mb-1">Dokumen Gambar</h6>
                            <h2 class="mb-0 fw-bold">{{ $imageCount }}</h2>
                        </div>
                        <div class="icon-shape bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="fas fa-file-image fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($totalDocuments > 0)
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ ($imageCount / $totalDocuments) * 100 }}%">
                            </div>
                        </div>
                        <small class="text-muted">{{ number_format(($imageCount / $totalDocuments) * 100, 1) }}% dari total</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted mb-1">Dokumen Lainnya</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalDocuments - ($pdfCount + $imageCount) }}</h2>
                        </div>
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="fas fa-file fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($totalDocuments > 0)
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ (($totalDocuments - ($pdfCount + $imageCount)) / $totalDocuments) * 100 }}%">
                            </div>
                        </div>
                        <small class="text-muted">File lainnya</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('documents.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3 mx-auto">
                                        <i class="fas fa-folder-open fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Semua Dokumen</h6>
                                    <p class="text-muted small mb-0">Lihat semua dokumen dalam sistem</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('documents.export') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3 mx-auto">
                                        <i class="fas fa-file-excel fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Export Excel</h6>
                                    <p class="text-muted small mb-0">Export data ke format Excel</p>
                                </div>
                            </a>
                        </div>
                        
                        @if(auth()->user()->isSuperAdmin())
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('documents.create') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-circle p-3 mb-3 mx-auto">
                                        <i class="fas fa-upload fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Upload Baru</h6>
                                    <p class="text-muted small mb-0">Upload dokumen baru ke sistem</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('users.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-shape bg-info bg-opacity-10 text-info rounded-circle p-3 mb-3 mx-auto">
                                        <i class="fas fa-users-cog fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Manajemen User</h6>
                                    <p class="text-muted small mb-0">Kelola pengguna sistem</p>
                                </div>
                            </a>
                        </div>
                        @else
                        <div class="col-lg-3 col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-shape bg-secondary bg-opacity-10 text-secondary rounded-circle p-3 mb-3 mx-auto">
                                        <i class="fas fa-eye fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">View Only</h6>
                                    <p class="text-muted small mb-0">Hak akses view dokumen</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Documents Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-history me-2 text-primary"></i>Dokumen Terbaru
                            @if(request('search'))
                                <small class="text-muted">(Hasil pencarian)</small>
                            @endif
                        </h5>
                        <div>
                            <span class="badge bg-light text-dark me-2">
                                <i class="fas fa-file me-1"></i>{{ $recentDocuments->count() }} dokumen
                            </span>
                            <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-primary">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentDocuments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">Nama Dokumen</th>
                                    <th class="border-0">No. Arsip</th>
                                    <th class="border-0">Tanggal Dokumen</th>
                                    <th class="border-0">Tipe File</th>
                                    @if(auth()->user()->isSuperAdmin())
                                    <th class="border-0">Upload Oleh</th>
                                    @endif
                                    <th class="border-0 text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDocuments as $doc)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="file-icon me-3">
                                                @if($doc->isPdf())
                                                <i class="fas fa-file-pdf text-danger"></i>
                                                @elseif(in_array($doc->file_type, ['jpg', 'jpeg', 'png', 'gif']))
                                                <i class="fas fa-file-image text-success"></i>
                                                @else
                                                <i class="fas fa-file text-secondary"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $doc->nama_dokumen }}</div>
                                                <small class="text-muted">{{ Str::limit($doc->deskripsi, 50) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($doc->no_arsip)
                                            <span class="badge bg-info">{{ $doc->no_arsip }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $tanggal = \Carbon\Carbon::parse($doc->tanggal_dokumen);
                                        @endphp
                                        <span class="badge bg-light text-dark">
                                            {{ $tanggal->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $doc->isPdf() ? 'danger' : 'success' }}-subtle text-{{ $doc->isPdf() ? 'danger' : 'success' }}">
                                            {{ strtoupper($doc->file_type) }}
                                        </span>
                                    </td>
                                    @if(auth()->user()->isSuperAdmin())
                                    <td>
                                        <small>{{ $doc->user->name }}</small>
                                    </td>
                                    @endif
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('documents.show', $doc) }}" class="btn btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('documents.view', $doc) }}" class="btn btn-outline-warning" title="Preview" target="_blank">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-primary" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">
                            @if(request('search'))
                                Tidak ditemukan dokumen dengan kata kunci "{{ request('search') }}"
                            @else
                                Belum ada dokumen di sistem
                            @endif
                        </h5>
                        @if(auth()->user()->isSuperAdmin() && !request('search'))
                        <a href="{{ route('documents.create') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus me-1"></i> Upload Dokumen Pertama
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-shape {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .icon-shape.rounded-circle {
        border-radius: 50% !important;
    }
    
    .file-icon {
        font-size: 1.5rem;
        width: 40px;
        text-align: center;
    }
    
    .card {
        border-radius: 12px;
        transition: transform 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    a.card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 1rem;
    }
    
    .table tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table tbody tr:last-child {
        border-bottom: none;
    }
    
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }
    
    .badge {
        padding: 0.4em 0.8em;
        font-weight: 500;
    }
    
    .btn-group-sm > .btn {
        border-radius: 6px;
        margin: 0 2px;
    }
    
    .progress {
        border-radius: 10px;
    }
    
    .progress-bar {
        border-radius: 10px;
    }
    
    .input-group .btn {
        border-radius: 0 8px 8px 0;
    }
    
    .input-group .form-control {
        border-radius: 8px 0 0 8px;
    }
    
    .input-group-text {
        border-radius: 8px 0 0 8px;
    }
</style>

<script>
    // Auto focus search input
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput && !searchInput.value) {
            searchInput.focus();
        }
    });
</script>
@endsection