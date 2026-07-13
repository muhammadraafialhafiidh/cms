@extends('layouts.auth')

@section('title', 'Login Admin - SILAPAN')

@section('content')
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary-custom mb-1">
                <i class="bi bi-shield-lock text-warning me-2"></i>SILAPAN
            </h3>
            <p class="text-secondary">Panel Admin DKPP Banyumas</p>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger pb-0">
                        <ul class="mb-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email Address</label>
                        <input type="email" class="form-control py-2" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email anda">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">Password</label>
                        <input type="password" class="form-control py-2" id="password" name="password" required placeholder="Masukkan password">
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label text-secondary" for="remember">Ingat Saya</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-custom py-2 fw-medium">
                            Masuk ke Panel <i class="bi bi-box-arrow-in-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('beranda') }}" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
