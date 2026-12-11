@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

<header class="navbar navbar-expand-md bg-white border-bottom sticky-top">
    <div class="container-xl">
        <a href="{{ route('projects.index') }}" class="navbar-brand d-flex align-items-center gap-2 text-decoration-none">
            <span class="avatar avatar-sm bg-red text-white fw-bold rounded-2">M</span>
            <div>
                <div class="fw-bold text-dark lh-1">MACI</div>
                <div class="text-secondary small">{{ $isAdmin ? 'Admin Command Center' : 'Portal Proyek Karyawan' }}</div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#maciNavMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="maciNavMenu">
            <ul class="navbar-nav ms-md-4 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects.index') ? 'active text-red fw-bold' : '' }}" href="{{ route('projects.index') }}">
                        <i class="ti ti-layout-dashboard me-1"></i> {{ $isAdmin ? 'Dashboard' : 'Proyek Saya' }}
                    </a>
                </li>

                @if ($isAdmin)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects.calendar') ? 'active text-red fw-bold' : '' }}" href="{{ route('projects.calendar') }}">
                            <i class="ti ti-calendar me-1"></i> Kalender
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects.infographics') ? 'active text-red fw-bold' : '' }}" href="{{ route('projects.infographics') }}">
                            <i class="ti ti-chart-bar me-1"></i> Infografis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects.finance') ? 'active text-red fw-bold' : '' }}" href="{{ route('projects.finance') }}">
                            <i class="ti ti-wallet me-1"></i> Keuangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active text-red fw-bold' : '' }}" href="{{ route('users.index') }}">
                            <i class="ti ti-users me-1"></i> Kelola User
                        </a>
                    </li>
                @endif
            </ul>

            <div class="navbar-nav flex-row ms-auto align-items-center gap-2 mt-2 mt-md-0">
                @auth
                    <span class="badge bg-red-lt text-red d-none d-lg-inline-flex align-items-center gap-1 px-3 py-2">
                        <i class="ti ti-user-check"></i> {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role ?? 'karyawan') }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                            <i class="ti ti-logout me-1"></i> Logout
                        </button>
                    </form>
                @endauth

                @if ($isAdmin)
                    <a href="{{ route('projects.create') }}" class="btn btn-sm btn-red fw-semibold">
                        <i class="ti ti-plus me-1"></i> Proyek Baru
                    </a>
                @endif
            </div>
        </div>
    </div>
</header>