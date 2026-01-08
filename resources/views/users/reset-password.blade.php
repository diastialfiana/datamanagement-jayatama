@extends('layouts.app')

@section('title', 'Manajemen Reset Password')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Manajemen Reset Password</h1>
            <p class="text-muted small mb-0">Reset password user secara manual.</p>
        </div>
    </div>

    {{-- SweetAlert Integration --}}
    @if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6',
            });
        });
    </script>
    @endif

    {{-- Error Alert --}}
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Pending Request Alert --}}
    @if(isset($pendingCount) && $pendingCount > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!sessionStorage.getItem('pendingAlertShown')) {
                Swal.fire({
                    icon: 'info',
                    title: 'Permintaan Reset Password',
                    html: 'Terdapat <strong>{{ $pendingCount }}</strong> permintaan reset password yang menunggu konfirmasi.',
                    confirmButtonText: 'Cek Daftar',
                    confirmButtonColor: '#3085d6',
                });
                sessionStorage.setItem('pendingAlertShown', 'true');
            }
        });
    </script>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
        </div>
        <div class="card-body">
            <!-- Search & Filter -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('users.reset-password') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Cari user berdasarkan nama atau email..." 
                                   value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Status Request</th>
                            <th class="text-center">Status Password</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td class="fw-bold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->isSuperAdmin())
                                    <span class="badge bg-danger">Super Admin</span>
                                @elseif($user->role === 'admin')
                                    <span class="badge bg-warning text-dark">Admin</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $pending = \App\Models\PasswordResetRequest::where('user_id', $user->id)
                                                ->where('status', 'pending')
                                                ->first();
                                @endphp
                                @if($pending)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($user->password_updated_at)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i> Updated
                                    </span>
                                    <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                        {{ $user->password_updated_at->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="badge bg-secondary">
                                        Belum Reset
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($user->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-danger shadow-sm"
                                            onclick="openResetModal('{{ $user->id }}', '{{ $user->name }}')">
                                        <i class="fas fa-key me-1"></i> Reset Password
                                    </button>
                                @else
                                    <span class="text-muted small">Current User</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Data user tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Manual Reset Password Modal -->
<div class="modal fade" id="resetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-lock me-2"></i>Reset Password User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resetForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Reset password untuk user: <strong id="resetUserName"></strong></p>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="new_password" name="password" required minlength="8" placeholder="Masukkan password baru">
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirm_password" name="password_confirmation" required placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openResetModal(userId, userName) {
        document.getElementById('resetUserName').textContent = userName;
        // Reset form inputs
        document.getElementById('new_password').value = '';
        document.getElementById('confirm_password').value = '';
        
        // Update action URL
        document.getElementById('resetForm').action = `{{ url('/admin/reset-password') }}/${userId}`;
        
        new bootstrap.Modal(document.getElementById('resetModal')).show();
    }
</script>
@endsection
