@extends('layouts.app')

@section('title', 'Management Akun Users')

@section('content')
<div class="pagetitle">
    <h1>Management Akun Users</h1>
    <nav>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item active">Management Akun Users</li>
    </ol>
    </nav>
</div>
<!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row">
                <!-- Table Monitoring Starlink -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">
                                Management Akun Users Monitoring Starlink
                            </h5>

                            <!-- Tombol Tambah User -->
                            @if (in_array('create', session('user_access', [])))
                                <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                    <i class="bi bi-person-plus-fill"></i> Tambah User
                                </button>
                            @endif

                            @php
                                $envRoles = [
                                    env('USERROLES'),
                                    env('SUPERUSER'),
                                    env('ADMINROLES'),
                                ];
                            @endphp
                            <div class="table-responsive">
                                <table class="table table-borderless datatable">
                                    @php
                                        $userAccess = session('user_access', []);
                                        $canUpdate = in_array('update', $userAccess);
                                        $canDelete = in_array('delete', $userAccess);
                                        $showActionColumn = $canUpdate || $canDelete;
                                    @endphp
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">username</th>
                                            <th scope="col">email</th>
                                            <th scope="col">roles</th>
                                            @if($showActionColumn)
                                                <th>action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($users as $index => $user)
                                            @php
                                                // Parse roles string to array
                                                $roles = is_string($user->roles)
                                                    ? explode(',', trim($user->roles, '{}'))
                                                    : (array)$user->roles;

                                                // Filter hanya role yang ada di ENV
                                                $filteredRoles = array_filter($roles, function ($role) use ($envRoles) {
                                                    return in_array(trim($role), $envRoles);
                                                });
                                            @endphp
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ $user->email ?? '-' }}</td>
                                                <td>
                                                    {{-- @if (is_array($user->roles))
                                                        {{ implode(', ', $user->roles) }}
                                                    @else
                                                        {{ $user->roles }}
                                                    @endif --}}
                                                    {{ implode(',', $filteredRoles) }}
                                                </td>
                                                @if($showActionColumn)
                                                    @if($canUpdate)
                                                        <td>
                                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                        </td>
                                                    @endif
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                                        <i class="bi bi-exclamation-circle me-2"></i> Data Kosong
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Table Monitoring Starlink -->
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
    {{-- Modal Tambah User --}}
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('management.users.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required minlength="8">
                                <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2" onclick="togglePassword('password')">
                                    <i class="bi bi-eye" id="icon-password"></i>
                                </button>
                            </div>
                            <small class="text-muted">Password minimal 8 karakter.</small>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8">
                                <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2" onclick="togglePassword('password_confirmation')">
                                    <i class="bi bi-eye" id="icon-password_confirmation"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="roles" class="form-label">Roles</label>
                            <select class="form-select" id="roles" name="roles" required>
                                @foreach ($envRoles as $role)
                                    <option value="{{ $role }}">{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- End Modal Tambah User --}}
    <!-- Modal Edit User -->
    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('management.users.update', $user->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edit User - {{ $user->username }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="username-{{ $user->id }}" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username-{{ $user->id }}" name="username" value="{{ $user->username }}" required>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="password-{{ $user->id }}" class="form-label">Password (Biarkan kosong jika tidak diubah)</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password-{{ $user->id }}" name="password" minlength="8">
                                <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2" onclick="togglePassword('password-{{ $user->id }}')">
                                    <i class="bi bi-eye" id="icon-password-{{ $user->id }}"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="password_confirmation-{{ $user->id }}" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation-{{ $user->id }}" name="password_confirmation" minlength="8">
                                <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2" onclick="togglePassword('password_confirmation-{{ $user->id }}')">
                                    <i class="bi bi-eye" id="icon-password_confirmation-{{ $user->id }}"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="roles-{{ $user->id }}" class="form-label">Roles</label>
                            <select class="form-select" id="roles-{{ $user->id }}" name="roles" required>
                                @foreach ($envRoles as $role)
                                    <option value="{{ $role }}" {{ in_array($role, explode(',', trim($user->roles, '{}'))) ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- End Modal Edit User -->
</section>

<script>
    function togglePassword(id) {
        var input = document.getElementById(id);
        var icon = document.getElementById('icon-' + id);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endsection
