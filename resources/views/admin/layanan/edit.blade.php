@extends('layouts.admin')

@section('title', 'Edit Layanan - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Layanan</h3>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Informasi Umum</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_layanan" required value="{{ old('nama_layanan', $layanan->nama_layanan) }}">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-medium">Bidang <span class="text-danger">*</span></label>
                            <select class="form-select" name="bidang_id" required>
                                <option value="">Pilih Bidang...</option>
                                @foreach($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}" {{ old('bidang_id', $layanan->bidang_id) == $bidang->id ? 'selected' : '' }}>{{ $bidang->nama_bidang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Jangka Waktu Penyelesaian</label>
                            <input type="text" class="form-control" name="jangka_waktu" value="{{ old('jangka_waktu', $layanan->jangka_waktu) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Biaya / Tarif</label>
                            <input type="text" class="form-control" name="biaya" value="{{ old('biaya', $layanan->biaya) }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Produk Layanan</label>
                        <input type="text" class="form-control" name="produk_layanan" value="{{ old('produk_layanan', $layanan->produk_layanan) }}">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Pengaturan</h5>
                    

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" {{ old('is_active', $layanan->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-medium" for="is_active">Aktifkan Layanan</label>
                        </div>
                        <div class="form-text">Layanan yang nonaktif tidak akan ditampilkan di halaman publik.</div>
                    </div>
                </div>
            </div>
            
            <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2">Deskripsi Detail</h5>
            
            <div class="mb-3">
                <label class="form-label fw-medium">Persyaratan</label>
                <textarea class="form-control" name="persyaratan" rows="4">{{ old('persyaratan', $layanan->persyaratan) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-medium">Sistem, Mekanisme, dan Prosedur</label>
                <textarea class="form-control" name="prosedur" rows="4">{{ old('prosedur', $layanan->prosedur) }}</textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-medium">Penanganan Pengaduan, Saran, dan Masukan</label>
                <textarea class="form-control" name="info_pengaduan" rows="3">{{ old('info_pengaduan', $layanan->info_pengaduan) }}</textarea>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary-custom px-4"><i class="bi bi-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
