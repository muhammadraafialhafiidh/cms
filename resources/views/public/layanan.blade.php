@extends('layouts.app')

@section('title', 'Layanan - SILAPAN')

@section('content')
<!-- Page Header -->
<section class="bg-primary-custom text-white pb-5" style="padding-top: 120px;">
    <div class="container py-4">
        <h1 class="display-5 fw-bold mb-2">Layanan Kami</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white text-decoration-none opacity-75">Beranda</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Layanan</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Filter & Grid -->
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <!-- Filter Tabs -->
        <div class="bg-white p-3 rounded shadow-sm mb-5">
            <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="layanan-filter">
                <li class="nav-item">
                    <button class="nav-link active fw-medium bg-primary-custom" data-filter="all">Semua Layanan</button>
                </li>
                @foreach($bidangs as $bidang)
                <li class="nav-item">
                    <button class="nav-link fw-medium text-dark" data-filter="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</button>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Grid Layanan -->
        <div class="row g-4" id="layanan-grid">
            @foreach($layanans as $layanan)
            <div class="col-md-6 col-lg-4 layanan-item" data-bidang="{{ $layanan->bidang_id }}">
                <div class="service-card d-flex flex-column position-relative">
                    <h5 class="fw-bold mb-3">{{ $layanan->nama_layanan }}</h5>
                    <div class="mb-3">
                        <span class="badge badge-bidang">{{ $layanan->bidang->nama_bidang }}</span>
                    </div>
                    <p class="text-secondary small mt-auto mb-4 line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        <i class="bi bi-clock me-1"></i> {{ $layanan->jangka_waktu }}<br>
                        <i class="bi bi-cash me-1"></i> {{ $layanan->biaya }}
                    </p>
                    <a href="{{ route('layanan.detail', $layanan->slug) }}" class="text-decoration-none fw-semibold stretched-link">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('#layanan-filter .nav-link');
    const items = document.querySelectorAll('.layanan-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-primary-custom');
                b.classList.add('text-dark');
            });
            // Add active class
            btn.classList.remove('text-dark');
            btn.classList.add('active', 'bg-primary-custom');

            const filterValue = btn.getAttribute('data-filter');

            items.forEach(item => {
                if(filterValue === 'all' || item.getAttribute('data-bidang') === filterValue) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
