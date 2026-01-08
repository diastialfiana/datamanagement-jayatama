@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<!-- Search Box di Dashboard -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('dashboard') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" 
                               name="search" 
                               placeholder="Cari dokumen di dashboard..."
                               value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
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

@if(auth()->user()->isSuperAdmin())
<div class="alert alert-success">
    <i class="fas fa-user-shield"></i> Anda login sebagai <strong>Super Admin</strong>. 
    Anda dapat mengakses semua dokumen dan fitur.
</div>
@else
<div class="alert alert-info">
    <i class="fas fa-user"></i> Anda login sebagai <strong>User Staff</strong>.
</div>
@endif


<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Dokumen Terbaru
                        @if(request('search'))
                            <small class="text-muted">(Hasil pencarian: "{{ request('search') }}")</small>
                        @endif
                    </h5>
                    <span class="badge bg-secondary">{{ $recentDocuments->count() }} dokumen</span>
                </div>
            </div>
            <div class="card-body">
                @if($recentDocuments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Dokumen</th>
                                <th>No. Arsip</th>
                                <th>Tanggal Dokumen</th>
                                <th>Tipe</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDocuments as $doc)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($doc->isPdf())
                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                        @else
                                            <i class="fas fa-file-image text-success me-2"></i>
                                        @endif
                                        <div>
                                            <strong>{{ Str::limit($doc->nama_dokumen, 40) }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($doc->deskripsi, 30) }}</small>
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
                                    <small>{{ $tanggal->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $doc->isPdf() ? 'danger' : 'success' }}">
                                        {{ strtoupper($doc->file_type) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                    <h5>Belum ada dokumen</h5>
                    <p class="text-muted">
                        @if(request('search'))
                            Tidak ditemukan dokumen dengan kata kunci "{{ request('search') }}"
                        @else
                            Belum ada dokumen yang diupload di sistem.
                        @endif
                    </p>
                    @if(auth()->user()->isSuperAdmin() && !request('search'))
                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Upload Dokumen Pertama
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Access Buttons -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Akses Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-2">
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-folder-open me-1"></i> Semua Dokumen
                        </a>
                    </div>
                    <div class="col-6 mb-2">
                        <a href="{{ route('documents.export') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-file-excel me-1"></i> Export Excel
                        </a>
                    </div>
                    @if(auth()->user()->isSuperAdmin())
                    <div class="col-6 mb-2">
                        <a href="{{ route('documents.create') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-upload me-1"></i> Upload Baru
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik Singkat</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <h3 class="text-primary mb-0">{{ $totalDocuments }}</h3>
                        <small class="text-muted">Total Dokumen</small>
                    </div>
                    <div class="col-6">
                        <h3 class="text-success mb-0">{{ $pdfCount + $imageCount }}</h3>
                        <small class="text-muted">File Terproses</small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 10px;">
                    <div class="progress-bar bg-danger" style="width: {{ $totalDocuments > 0 ? ($pdfCount / $totalDocuments * 100) : 0 }}%"></div>
                    <div class="progress-bar bg-success" style="width: {{ $totalDocuments > 0 ? ($imageCount / $totalDocuments * 100) : 0 }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <small class="text-danger">
                        <i class="fas fa-square"></i> PDF ({{ $pdfCount }})
                    </small>
                    <small class="text-success">
                        <i class="fas fa-square"></i> Gambar ({{ $imageCount }})
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection