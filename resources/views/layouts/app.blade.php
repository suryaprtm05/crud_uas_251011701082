<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EkskulHub - Sistem Informasi Ekstrakurikuler')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --dark-bg: #0f172a;
            --surface-bg: #f8fafc;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-modern {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-modern .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .navbar-modern .nav-link:hover,
        .navbar-modern .nav-link.active {
            color: #38bdf8;
        }
        .btn-primary-modern {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.25rem;
            transition: all 0.25s ease;
        }
        .btn-primary-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
            color: #fff;
        }
        .card-modern {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .badge-soft-indigo {
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 600;
            padding: 0.45em 0.85em;
            border-radius: 8px;
        }

        /* Styling Khusus Sidebar Admin */
        .admin-wrapper {
            display: flex;
            flex: 1;
        }
        .admin-sidebar {
            width: 265px;
            background: #0f172a;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        .admin-sidebar .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }
        .admin-sidebar .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .admin-sidebar .sidebar-link.active {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
        }
        .admin-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
    </style>
    @stack('styles')
</head>
<body>

@if(request()->is('admin/*') && Auth::check())
    <!-- ================= TAMPILAN KHUSUS ADMIN (SIDEBAR KIRI) ================= -->
    <div class="admin-wrapper">
        <!-- Sidebar Kiri (Desktop) -->
        <aside class="admin-sidebar d-none d-lg-flex p-3">
           <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white text-decoration-none px-2 py-2 mb-3" href="{{ route('landing') }}">
    <img src="{{ asset('images/logo-unpam.png') }}" alt="Logo UNPAM" width="38" height="38" class="object-fit-contain bg-white rounded-3 p-1">
    <div>
        <span class="fs-5 d-block lh-1">Ekskul<span class="text-info">Hub</span></span>
        <small class="text-secondary fw-normal" style="font-size: 0.68rem;">SI UNPAM</small>
    </div>
</a>

            <div class="px-2 mb-3">
                <div class="p-3 rounded-3 bg-white bg-opacity-10">
                    <small class="text-info d-block" style="font-size: 0.72rem;">Administrator</small>
                    <span class="fw-semibold text-white small">{{ Auth::user()->name }}</span>
                </div>
            </div>

            <small class="text-uppercase text-secondary fw-bold px-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">Menu Pengelola</small>
            <nav class="d-flex flex-column gap-1 flex-grow-1">
                <a href="{{ route('ekskul.index') }}" class="sidebar-link {{ request()->routeIs('ekskul.*') ? 'active' : '' }}">
                    <i class="bi bi-trophy-fill fs-5"></i>
                    <span>Kelola Ekskul</span>
                </a>
                <a href="{{ route('admin.profil.edit') }}" class="sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                    <i class="bi bi-bullseye fs-5"></i>
                    <span>Edit Visi & Misi</span>
                </a>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill fs-5"></i>
                    <span>Kelola User Admin</span>
                </a>

                <hr class="border-secondary border-opacity-25 my-2">

                <a href="{{ route('landing') }}" class="sidebar-link">
                    <i class="bi bi-globe fs-5"></i>
                    <span>Lihat Web Publik</span>
                </a>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold btn-sm py-2">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout ({{ Auth::user()->username }})
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Kanan Admin -->
        <div class="admin-content">
            <!-- Topbar Mobile Admin -->
            <nav class="navbar navbar-dark bg-dark d-lg-none px-3 py-2">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('landing') }}">
                    <span class="bg-primary text-white rounded-3 px-2 py-1"><i class="bi bi-lightning-charge-fill"></i></span>
                    <span>Ekskul<span class="text-info">Hub</span></span>
                </a>
                <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminMenu">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </nav>

            <!-- Offcanvas Menu Mobile -->
            <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileAdminMenu">
                <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                    <h5 class="offcanvas-title fw-bold">Menu Pengelola</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column gap-2">
                    <a href="{{ route('ekskul.index') }}" class="btn text-start {{ request()->routeIs('ekskul.*') ? 'btn-primary' : 'btn-outline-light border-0' }}">
                        <i class="bi bi-trophy-fill me-2"></i> Kelola Ekskul
                    </a>
                    <a href="{{ route('admin.profil.edit') }}" class="btn text-start {{ request()->routeIs('admin.profil.*') ? 'btn-primary' : 'btn-outline-light border-0' }}">
                        <i class="bi bi-bullseye me-2"></i> Edit Visi & Misi
                    </a>
                    <a href="{{ route('users.index') }}" class="btn text-start {{ request()->routeIs('users.*') ? 'btn-primary' : 'btn-outline-light border-0' }}">
                        <i class="bi bi-people-fill me-2"></i> Kelola User Admin
                    </a>
                    <a href="{{ route('landing') }}" class="btn btn-outline-info text-start mt-2">
                        <i class="bi bi-globe me-2"></i> Lihat Web Publik
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-auto">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">Logout</button>
                    </form>
                </div>
            </div>

            <main class="flex-grow-1">
                @yield('content')
            </main>

            <footer class="bg-white text-muted py-3 border-top text-center small mt-auto">
                UAS Rekayasa Web — Sistem Informasi S-1 UNPAM | Ahmad Surya Pratama (251011701082)
            </footer>
        </div>
    </div>

@else
    <!-- ================= TAMPILAN HALAMAN PUBLIK & LOGIN ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-modern sticky-top py-3">
        <div class="container">
           <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('landing') }}">
    <img src="{{ asset('images/logo-unpam.png') }}" alt="Logo UNPAM" width="38" height="38" class="object-fit-contain bg-white rounded-3 p-1">
    <div class="lh-1">
        <span>Ekskul<span class="text-info">Hub</span></span>
        <small class="d-block text-light text-opacity-50 fw-normal" style="font-size: 0.68rem;">Universitas Pamulang</small>
    </div>
</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('landing') ? 'active fw-semibold' : '' }}" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active fw-semibold' : '' }}" href="{{ route('profil') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('publik.ekskul') ? 'active fw-semibold' : '' }}" href="{{ route('publik.ekskul') }}">Daftar Ekskul</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-semibold' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-semibold' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                    </li>

                    @auth
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-info btn-sm rounded-3 px-3 fw-semibold" href="{{ route('ekskul.index') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        </li>
                        <li class="nav-item ms-lg-1">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('login') }}" class="btn btn-primary-modern btn-sm">
                                <i class="bi bi-shield-lock me-1"></i> Login Admin
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-secondary py-4 border-top border-secondary border-opacity-25 mt-auto">
        <div class="container text-center small">
            <p class="mb-1 text-light fw-semibold">UAS Rekayasa Web — Program Studi Sistem Informasi S-1 UNPAM</p>
            <p class="mb-0">Dikembangkan oleh Ahmad Surya Pratama (NIM: 251011701082)</p>
        </div>
    </footer>
@endif

<!-- jQuery, Bootstrap 5 & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>