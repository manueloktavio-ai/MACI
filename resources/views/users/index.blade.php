<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User — MACI</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.11.0/tabler-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="page">
        @if (View::exists('projects.partials.navbar'))
            @include('projects.partials.navbar')
        @endif

        <div class="page-wrapper">
            <div class="page-header d-print-none py-3">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title mb-0">Kelola User & Role</h2>
                            <div class="text-secondary small">Atur akun pengguna dan hak akses Admin / Karyawan di aplikasi MACI.</div>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                                <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <div class="container-xl">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible bg-white" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-check me-2 text-success"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible bg-white" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-alert-circle me-2 text-danger"></i>
                                <div>{{ session('error') }}</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger bg-white" role="alert">
                            <div class="fw-bold mb-1">Periksa kembali inputan kamu:</div>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"><i class="ti ti-user-plus me-2 text-red"></i>Tambah User Baru</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('users.store') }}" method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label required">Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="budi@maci.local" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Password</label>
                                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required">Role</label>
                                            <select name="role" class="form-select" required>
                                                <option value="karyawan" {{ old('role') === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-red w-100 fw-semibold">
                                            <i class="ti ti-plus me-1"></i> Simpan User
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title"><i class="ti ti-users me-2 text-red"></i>Daftar User ({{ $users->count() }})</h3>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter card-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nama & Email</th>
                                                <th>Role</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($users as $index => $user)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                                        <div class="text-secondary small">{{ $user->email }}</div>
                                                    </td>
                                                    <td>
                                                        @if (($user->role ?? 'karyawan') === 'admin')
                                                            <span class="badge bg-red text-white">ADMIN</span>
                                                        @else
                                                            <span class="badge bg-blue-lt text-blue">KARYAWAN</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editUserModal-{{ $user->id }}"
                                                        >
                                                            <i class="ti ti-edit"></i> Edit
                                                        </button>

                                                        @if (auth()->id() !== $user->id)
                                                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada data user.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($users as $user)
        <div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit User — {{ $user->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label required">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="karyawan" {{ ($user->role ?? 'karyawan') === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                                    <option value="admin" {{ ($user->role ?? 'karyawan') === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Password Baru (Opsional)</label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-red">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
</body>
</html>