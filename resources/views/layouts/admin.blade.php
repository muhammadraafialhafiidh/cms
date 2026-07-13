<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin ' . app_setting('app_short_name', 'SILAPAN'))</title>
    <meta name="robots" content="noindex, nofollow">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        body {
            background-color: var(--bg-light);
        }
        .admin-sidebar {
            width: 250px;
            background-color: var(--primary-dark);
            min-height: calc(100vh - 60px);
            color: #fff;
            transition: all 0.3s;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: #fff;
        }
        .admin-sidebar .nav-link.active {
            border-left: 4px solid var(--accent);
        }
        .admin-sidebar .menu-header {
            font-size: 10px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 16px 20px 4px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .admin-topbar {
            height: 60px;
            background-color: #fff;
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .main-content {
            flex-grow: 1;
            padding: 24px;
            width: 100%;
            overflow-x: hidden;
        }
        .wrapper {
            display: flex;
            width: 100%;
        }
        @media (max-width: 767.98px) {
            .main-content {
                padding: 15px;
            }
            .admin-sidebar {
                min-height: 100vh;
                width: 60% !important; 
                max-width: 300px;
            }
        }
        @media (min-width: 768px) {
            .admin-sidebar.offcanvas-md {
                width: 250px !important;
                background-color: var(--primary-dark) !important;
                flex-grow: 0 !important;
                height: auto !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Topbar -->
    <nav class="navbar admin-topbar sticky-top px-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <!-- Mobile Toggle Button -->
            <button class="btn btn-light d-md-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h5 class="mb-0 text-primary-custom fw-semibold d-none d-sm-block" style="font-family: 'Poppins', sans-serif;">{{ app_setting('app_short_name', 'SILAPAN') }} <span class="text-muted fw-normal fs-6">| Panel Admin</span></h5>
            <h5 class="mb-0 text-primary-custom fw-semibold d-block d-sm-none" style="font-family: 'Poppins', sans-serif;">Admin</h5>
        </div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-4 text-secondary me-2 d-none d-sm-inline"></i>
                <span class="fw-medium">{{ Auth::user()->name ?? 'Admin' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar offcanvas-md offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header d-md-none border-bottom border-secondary" style="background-color: var(--primary-dark);">
                <h5 class="offcanvas-title text-white" id="adminSidebarLabel">Menu Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                <div class="w-100">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    
                    <div class="menu-header">KONTEN</div>
                    <a href="{{ route('admin.beranda.edit') }}" class="nav-link {{ request()->routeIs('admin.beranda.*') ? 'active' : '' }}"><i class="bi bi-house me-2"></i> Beranda</a>
                    <a href="{{ route('admin.bidang.index') }}" class="nav-link {{ request()->routeIs('admin.bidang.*') ? 'active' : '' }}"><i class="bi bi-diagram-3 me-2"></i> Bidang</a>
                    <a href="{{ route('admin.layanan.index') }}" class="nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}"><i class="bi bi-card-list me-2"></i> Layanan</a>
                    <a href="{{ route('admin.kontak.edit') }}" class="nav-link {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}"><i class="bi bi-telephone me-2"></i> Kontak</a>
                    
                    @if(Auth::check() && Auth::user()->role === 'super_admin')
                    <div class="menu-header">SUPER ADMIN</div>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i> Kelola Admin</a>
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i> Pengaturan Web</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 4rem;"></i>
                    <h4 class="fw-bold mt-3">Apakah Anda Yakin?</h4>
                    <p class="text-muted mb-4">Data yang dihapus tidak dapat dikembalikan lagi.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger px-4" id="btnConfirmDelete">Ya, Hapus Data</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Global Admin Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Loading State on Form Submit
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                // Ignore delete forms and search forms
                if (form.classList.contains('delete-form') || form.method.toUpperCase() === 'GET') return;
                
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...';
                    }
                });
            });

            // Global Delete Confirmation Modal
            let deleteFormToSubmit = null;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    deleteFormToSubmit = this;
                    deleteModal.show();
                });
            });

            document.getElementById('btnConfirmDelete').addEventListener('click', function() {
                if (deleteFormToSubmit) {
                    this.disabled = true;
                    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menghapus...';
                    deleteFormToSubmit.submit();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
