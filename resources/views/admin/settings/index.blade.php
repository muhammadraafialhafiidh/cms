@extends('layouts.admin')

@section('title', 'Pengaturan Web - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Pengaturan Web</h4>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="app_name" class="form-label fw-semibold">Nama Aplikasi / Instansi</label>
                        <input type="text" class="form-control @error('app_name') is-invalid @enderror" id="app_name" name="app_name" value="{{ old('app_name', app_setting('app_name', 'DKPP Kabupaten Banyumas')) }}" required>
                        <div class="form-text">Contoh: Sistem Informasi Layanan Pangan dan Perikanan Kabupaten Banyumas</div>
                        @error('app_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="app_short_name" class="form-label fw-semibold">Nama Singkat (Header/Navbar)</label>
                        <input type="text" class="form-control @error('app_short_name') is-invalid @enderror" id="app_short_name" name="app_short_name" value="{{ old('app_short_name', app_setting('app_short_name', 'DKPP')) }}" required>
                        <div class="form-text">Contoh: DKPP</div>
                        @error('app_short_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="app_logo" class="form-label fw-semibold">Logo Aplikasi (Opsional)</label>
                        <input type="file" class="form-control @error('app_logo') is-invalid @enderror" id="app_logo" name="app_logo" accept="image/png, image/jpeg, image/svg+xml">
                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah logo. Disarankan ukuran proporsional (kotak/lingkaran) dengan format PNG transparan.</div>
                        @error('app_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i> Simpan Pengaturan
                    </button>
                </div>
                
                <div class="col-md-4 text-center mt-4 mt-md-0">
                    <h6 class="fw-bold mb-3 text-muted">Pratinjau Logo Saat Ini</h6>
                    <div class="p-4 bg-light rounded-4 d-inline-block border">
                        @if(app_setting('app_logo'))
                            <img src="{{ asset('images/' . app_setting('app_logo')) }}" alt="Logo Aplikasi" class="img-fluid" style="max-height: 150px;">
                        @else
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Bawaan" class="img-fluid" style="max-height: 150px;">
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
