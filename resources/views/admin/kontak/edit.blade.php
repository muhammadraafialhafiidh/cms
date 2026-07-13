@extends('layouts.admin')

@section('title', 'Manajemen Kontak - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Informasi Kontak</h3>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.kontak.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary-custom"><i class="bi bi-geo-alt me-2"></i>Kantor Utama</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="3">{{ old('alamat', $kontak->alamat) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Telepon / Fax</label>
                        <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $kontak->telepon) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kontak Langsung (HP/WA)</label>
                        <input type="text" class="form-control" name="kontak_langsung" value="{{ old('kontak_langsung', $kontak->kontak_langsung) }}">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Alamat Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', $kontak->email) }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Google Maps Embed URL (src iframe)</label>
                        <textarea class="form-control" name="map_embed" rows="3" placeholder="https://www.google.com/maps/embed?...">{{ old('map_embed', $kontak->map_embed) }}</textarea>
                        <div class="form-text">Masukkan nilai <code>src="..."</code> dari kode Embed Google Maps Anda. Biarkan kosong untuk menggunakan peta bawaan.</div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-warning"><i class="bi bi-headset me-2"></i>Kanal Pengaduan & Sosmed</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nomor Lapak Aduan Banyumas</label>
                        <input type="text" class="form-control" name="whatsapp" value="{{ old('whatsapp', $kontak->whatsapp) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Link SUSANMAS</label>
                        <input type="text" class="form-control" name="link_susanmas" value="{{ old('link_susanmas', $kontak->link_susanmas) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Link Instagram</label>
                        <input type="text" class="form-control" name="link_instagram" value="{{ old('link_instagram', $kontak->link_instagram) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Link Facebook</label>
                        <input type="text" class="form-control" name="link_facebook" value="{{ old('link_facebook', $kontak->link_facebook) }}">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Link Twitter / X</label>
                        <input type="text" class="form-control" name="link_twitter" value="{{ old('link_twitter', $kontak->link_twitter) }}">
                    </div>
                </div>
            </div>
            
            <hr class="mt-4">
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary-custom px-4"><i class="bi bi-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
