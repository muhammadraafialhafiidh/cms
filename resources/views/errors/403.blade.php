@extends('layouts.auth')

@section('title', 'Akses Ditolak - SILAPAN')

@section('content')
<div class="container py-5 my-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h1 class="display-1 fw-bold text-danger mb-3">403</h1>
            <h2 class="h3 fw-semibold mb-3">Akses Ditolak!</h2>
            <p class="text-muted mb-5">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin yang diperlukan untuk mengakses halaman ini.' }}</p>
        </div>
    </div>
</div>
@endsection
