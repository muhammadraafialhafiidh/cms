@extends('layouts.app')

@section('title', $layanan->nama_layanan . ' - SILAPAN')

@section('content')
<!-- Page Header -->
<section class="bg-primary-custom text-white pb-5" style="padding-top: 120px;">
    <div class="container py-4">
        <div class="d-flex align-items-center mb-3">
            <div>
                <h1 class="display-6 fw-bold mb-1">{{ $layanan->nama_layanan }}</h1>
                <span class="badge bg-light text-primary-custom">{{ $layanan->bidang->nama_bidang }}</span>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white text-decoration-none opacity-75">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('layanan') }}" class="text-white text-decoration-none opacity-75">Layanan</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="bg-white rounded shadow-sm overflow-hidden">
                    <div class="accordion accordion-flush" id="accordionLayanan">
                        <!-- 1. Persyaratan -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    <i class="bi bi-card-checklist me-2"></i> 1. Persyaratan
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    {!! nl2br(e($layanan->persyaratan)) !!}
                                </div>
                            </div>
                        </div>

                        <!-- 2. Mekanisme & Prosedur -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    <i class="bi bi-diagram-3 me-2"></i> 2. Sistem, Mekanisme, dan Prosedur
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    {!! nl2br(e($layanan->prosedur)) !!}
                                </div>
                            </div>
                        </div>

                        <!-- 3. Jangka Waktu -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    <i class="bi bi-clock-history me-2"></i> 3. Jangka Waktu Penyelesaian
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    {{ $layanan->jangka_waktu }}
                                </div>
                            </div>
                        </div>

                        <!-- 4. Biaya / Tarif -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    <i class="bi bi-cash-coin me-2"></i> 4. Biaya / Tarif
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    @if(strtolower($layanan->biaya) == 'gratis')
                                        <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i> GRATIS</span>
                                    @else
                                        {{ $layanan->biaya }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- 5. Produk Layanan -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                    <i class="bi bi-box-seam me-2"></i> 5. Produk Layanan
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    {{ $layanan->produk_layanan }}
                                </div>
                            </div>
                        </div>

                        <!-- 6. Penanganan Pengaduan -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-primary-light text-primary-custom fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                                    <i class="bi bi-headset me-2"></i> 6. Penanganan Pengaduan, Saran, dan Masukan
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionLayanan">
                                <div class="accordion-body">
                                    {!! nl2br(e($layanan->info_pengaduan)) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">Ringkasan Layanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="text-warning fs-3 me-3"><i class="bi bi-stopwatch"></i></div>
                            <div>
                                <h6 class="mb-1 text-muted">Jangka Waktu</h6>
                                <p class="mb-0 fw-medium">{{ $layanan->jangka_waktu }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex">
                            <div class="text-warning fs-3 me-3"><i class="bi bi-wallet2"></i></div>
                            <div>
                                <h6 class="mb-1 text-muted">Biaya / Tarif</h6>
                                <p class="mb-0 fw-medium">{{ $layanan->biaya }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($layananTerkait->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">Layanan Terkait</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($layananTerkait as $terkait)
                        <a href="{{ route('layanan.detail', $terkait->slug) }}" class="list-group-item list-group-item-action py-3">
                            <div>
                                <h6 class="mb-1 fw-medium">{{ $terkait->nama_layanan }}</h6>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('layanan') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Layanan</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
