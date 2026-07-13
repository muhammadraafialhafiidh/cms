@extends('layouts.app')

@push('styles')
<style>
    .hero-section {
        position: relative;
        overflow: hidden;
        background-color: #0b1a26;
    }
    .hero-title {
        font-size: 3rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    }
    .hero-image {
        width: 100%;
        height: 100vh;
        object-fit: contain; /* Gambar tidak terpotong */
        object-position: center;
    }
    .hero-text-overlay {
        align-items: center;
    }
    
    @media (max-width: 991.98px) {
        .hero-title {
            font-size: 2rem; 
        }
        .hero-subtitle {
            font-size: 1rem;
        }
        .hero-image {
            height: 60vh; /* Mengurangi ruang kosong di Tablet */
        }
    }
    
    @media (max-width: 767.98px) {
        .hero-title {
            font-size: 1.2rem; 
        }
        .hero-subtitle {
            font-size: 0.8rem;
        }
        .hero-image {
            height: 50vh; /* Lebih pendek lagi di HP agar proporsional */
        }
        .hero-text-overlay {
            align-items: flex-end !important; 
            padding-bottom: 30px;
        }
        .hero-buttons .btn {
            padding: 0.4rem 1.5rem !important; 
            font-size: 0.9rem !important;
            width: auto;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    
    @if($heroImages->count() > 0)
    <div id="heroCarousel" class="carousel slide carousel-fade w-100" data-bs-ride="carousel" data-bs-pause="false" data-bs-interval="5000">
        <div class="carousel-inner h-100">
            @foreach($heroImages as $index => $img)
            <div class="carousel-item h-100 {{ $index == 0 ? 'active' : '' }} overflow-hidden">
                <!-- Latar Belakang Blur Biru -->
                <div class="position-absolute w-100 h-100" style="background-image: url('{{ asset($img->path) }}'); background-size: cover; background-position: center; filter: blur(30px); transform: scale(1.15); z-index: 0;"></div>
                <div class="position-absolute w-100 h-100" style="background-color: rgba(11, 26, 38, 0.7); z-index: 1;"></div>
                
                <!-- Gambar Asli (Utuh) -->
                <img src="{{ asset($img->path) }}" class="hero-image position-relative" style="z-index: 2;" alt="Hero Image">
            </div>
            @endforeach
        </div>
        
        @if($heroImages->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="z-index: 3; width: 5%;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="z-index: 3; width: 5%;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        @endif
    </div>
    @else
    <div class="w-100" style="background: linear-gradient(rgba(26,82,118,0.8), rgba(21,67,96,0.9)); height: 100vh;"></div>
    @endif

    <div class="position-absolute w-100 h-100 d-flex justify-content-center hero-text-overlay" style="top: 0; left: 0; z-index: 2; pointer-events: none;">
        <div class="container text-center text-white" style="pointer-events: auto;">
            @if(!empty($contents['hero_title']->content))
            <h1 class="hero-title fw-bold mb-3">{{ $contents['hero_title']->content }}</h1>
            @endif
            @if(!empty($contents['hero_subtitle']->content))
            <p class="hero-subtitle mb-4">{{ $contents['hero_subtitle']->content }}</p>
            @endif
            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 mt-3 hero-buttons">
                <a href="{{ route('layanan') }}" class="btn btn-warning btn-lg px-4">Lihat Layanan</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg px-4">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                @if($tentangImages->count() > 0)
                <div id="tentangCarousel" class="carousel slide rounded shadow-sm overflow-hidden bg-light" data-bs-ride="carousel">
                    <div class="carousel-inner" style="background-color: #f8f9fa;">
                        @foreach($tentangImages as $index => $img)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset($img->path) }}" class="d-block w-100" style="height: auto; max-height: 500px; object-fit: contain; padding: 10px;" alt="Tentang Kami">
                        </div>
                        @endforeach
                    </div>
                    @if($tentangImages->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#tentangCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#tentangCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    @endif
                </div>
                @else
                <div class="bg-light rounded p-5 d-flex align-items-center justify-content-center" style="height: 350px;">
                    <i class="bi bi-image text-muted fs-1"></i>
                </div>
                @endif
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold mb-4">{{ $contents['tentang']->title ?? 'Tentang DKPP Banyumas' }}</h2>
                <div class="text-secondary" style="line-height: 1.8;">
                    {!! $contents['tentang']->content ?? 'Portal informasi layanan publik berbasis web untuk Dinas Ketahanan Pangan dan Perikanan (DKPP) Kabupaten Banyumas.' !!}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="py-5 bg-primary-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="fw-bold mb-3 d-flex align-items-center text-primary-custom">
                            <i class="bi bi-bullseye text-warning me-3 fs-2"></i> {{ $contents['visi']->title ?? 'VISI' }}
                        </h3>
                        <p class="text-secondary">{!! $contents['visi']->content ?? 'Visi DKPP Banyumas' !!}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="fw-bold mb-3 d-flex align-items-center text-primary-custom">
                            <i class="bi bi-rocket-takeoff text-warning me-3 fs-2"></i> {{ $contents['misi']->title ?? 'MISI' }}
                        </h3>
                        <p class="text-secondary">{!! $contents['misi']->content ?? 'Misi DKPP Banyumas' !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Unggulan Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Layanan Kami</h2>
            <p class="text-secondary">Standar Pelayanan DKPP Kabupaten Banyumas</p>
        </div>
        <div class="row g-4">
            @foreach($layananUnggulan as $layanan)
            <div class="col-md-4">
                <div class="service-card position-relative">
                    <h5 class="fw-bold mb-3">{{ $layanan->nama_layanan }}</h5>
                    <span class="badge badge-bidang mb-3">{{ $layanan->bidang->nama_bidang }}</span>
                    <p class="text-secondary small line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        Jangka Waktu: {{ $layanan->jangka_waktu }}<br>
                        Biaya: {{ $layanan->biaya }}
                    </p>
                    <a href="{{ route('layanan.detail', $layanan->slug) }}" class="text-decoration-none fw-semibold stretched-link">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('layanan') }}" class="btn btn-outline-primary px-4 py-2">Lihat Semua Layanan <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- Statistik Section -->
<section class="py-5 bg-primary-custom text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0 border-end border-light border-opacity-25">
                <div class="display-3 fw-bold mb-2">{{ $totalLayanan }}</div>
                <div class="fs-5 opacity-75">Layanan<br>Tersedia</div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0 border-end border-light border-opacity-25">
                <div class="display-3 fw-bold mb-2">{{ $totalBidang }}</div>
                <div class="fs-5 opacity-75">Bidang<br>Ditangani</div>
            </div>
            <div class="col-md-4">
                <div class="display-3 fw-bold mb-2"><i class="bi bi-cash-coin"></i></div>
                <div class="fs-5 opacity-75">Gratis<br>Tanpa Biaya</div>
            </div>
        </div>
    </div>
</section>
@endsection
