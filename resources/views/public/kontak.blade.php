@extends('layouts.app')

@section('title', 'Hubungi Kami - SILAPAN')

@section('content')
<!-- Page Header -->
<section class="bg-primary-custom text-white pb-5" style="padding-top: 120px;">
    <div class="container py-4">
        <h1 class="display-5 fw-bold mb-2">Hubungi Kami</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white text-decoration-none opacity-75">Beranda</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Kontak</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Informasi Kontak -->
            <div class="col-lg-4">
                <div class="bg-white p-4 rounded shadow-sm h-100" style="border-left: 4px solid var(--primary);">
                    <h5 class="fw-bold mb-4 text-primary-custom border-bottom pb-2"><i class="bi bi-geo-alt me-2"></i> Kantor Utama</h5>
                    
                    <div class="mb-4">
                        <label class="text-secondary small fw-bold text-uppercase">Alamat</label>
                        <p class="fw-medium mb-0">{{ $kontak->alamat ?? '-' }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="text-secondary small fw-bold text-uppercase">Telepon / Fax</label>
                        <p class="fw-medium mb-0">{{ $kontak->telepon ?? '-' }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="text-secondary small fw-bold text-uppercase">Kontak Langsung</label>
                        <p class="fw-medium mb-0">{{ $kontak->kontak_langsung ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="text-secondary small fw-bold text-uppercase">Email</label>
                        <p class="fw-medium mb-0">{{ $kontak->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Kanal Pengaduan -->
            <div class="col-lg-8">
                <div class="bg-white p-4 rounded shadow-sm h-100" style="border-left: 4px solid var(--accent);">
                    <h5 class="fw-bold mb-4 text-warning border-bottom pb-2"><i class="bi bi-headset me-2"></i> Kanal Pengaduan Eksternal</h5>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-light rounded-circle p-3 me-3 text-primary-custom fs-4"><i class="bi bi-telephone-inbound"></i></div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Lapak Aduan Banyumas</h6>
                                    <p class="mb-0 text-secondary">{{ $kontak->whatsapp ?? '-' }}</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-3 me-3 text-primary-custom fs-4"><i class="bi bi-globe"></i></div>
                                <div>
                                    <h6 class="mb-1 fw-bold">SUSANMAS</h6>
                                    <a href="{{ $kontak->link_susanmas ?? '#' }}" target="_blank" class="text-decoration-none">Buka Website <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Media Sosial</h6>
                            <div class="d-flex gap-3">
                                <a href="{{ $kontak->link_whatsapp ?? '#' }}" class="btn btn-outline-success rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-whatsapp fs-5"></i></a>
                                <a href="{{ $kontak->link_instagram ?? '#' }}" class="btn btn-outline-danger rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-instagram fs-5"></i></a>
                                <a href="{{ $kontak->link_facebook ?? '#' }}" class="btn btn-outline-primary rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-facebook fs-5"></i></a>
                                <a href="{{ $kontak->link_twitter ?? '#' }}" class="btn btn-outline-dark rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-twitter-x fs-5"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
            <iframe src="{{ $kontak->map_embed ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.2731832152866!2d109.23933931477524!3d-7.42398499464402!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655e8bc803e085%3A0x7d0224d0818318e8!2sDinas%20Ketahanan%20Pangan%20dan%20Perikanan%20Kabupaten%20Banyumas!5e0!3m2!1sid!2sid!4v1684307525316!5m2!1sid!2sid' }}" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <!-- Jam Pelayanan -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-primary-light p-4 rounded text-center">
                    <h5 class="fw-bold text-primary-custom mb-4"><i class="bi bi-clock me-2"></i> Jam Pelayanan</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="text-secondary fw-bold">Senin – Kamis</h6>
                            <p class="mb-0 fw-medium">07.30 – 15.30 WIB</p>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="text-secondary fw-bold">Jumat</h6>
                            <p class="mb-0 fw-medium">07.30 – 11.30 WIB</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-secondary fw-bold">Sabtu – Minggu</h6>
                            <p class="mb-0 fw-medium text-danger">Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
