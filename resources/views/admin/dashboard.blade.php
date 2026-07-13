@extends('layouts.admin')

@section('title', 'Dashboard - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Dashboard</h3>
    <div class="text-secondary">
        Selamat datang, {{ Auth::user()->name }}!
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-primary-light text-primary-custom rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-diagram-3 fs-3"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ $totalBidang }}</h2>
                <p class="text-secondary mb-0">Total Bidang</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-card-list fs-3"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ $totalLayanan }}</h2>
                <p class="text-secondary mb-0">Total Layanan</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-check-circle fs-3"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ $layananAktif }}</h2>
                <p class="text-secondary mb-0">Layanan Aktif</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-x-circle fs-3"></i>
                </div>
                <h2 class="fw-bold mb-1">{{ $layananNonaktif }}</h2>
                <p class="text-secondary mb-0">Layanan Nonaktif</p>
            </div>
        </div>
    </div>
</div>
@endsection
