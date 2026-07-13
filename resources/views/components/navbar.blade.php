<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top navbar-transparent">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('beranda') }}">
            @if(app_setting('app_logo'))
                <img src="{{ asset('images/' . app_setting('app_logo')) }}" alt="Logo" class="me-2" style="height: 40px; width: auto;">
            @else
                <i class="bi bi-shield-check me-2 fs-3 text-warning"></i> 
            @endif
            <span>{{ app_setting('app_short_name', 'DKPP') }}<br><small class="fw-normal" style="font-size: 11px;">{{ app_setting('app_name', 'DKPP Kabupaten Banyumas') }}</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan*') ? 'active' : '' }}" href="{{ route('layanan') }}">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
