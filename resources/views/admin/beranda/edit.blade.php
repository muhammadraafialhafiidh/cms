@extends('layouts.admin')

@section('title', 'Manajemen Beranda - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Konten Beranda</h3>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.beranda.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary-custom">Hero Section</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Hero Title</label>
                        <input type="hidden" name="hero_title[title]" value="Hero Title">
                        <textarea class="form-control" name="hero_title[content]" rows="3">{{ $contents['hero_title']->content ?? '' }}</textarea>
                        <div class="form-text">Kosongkan jika banner Anda sudah memiliki teks.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Hero Subtitle</label>
                        <input type="hidden" name="hero_subtitle[title]" value="Hero Subtitle">
                        <textarea class="form-control" name="hero_subtitle[content]" rows="2">{{ $contents['hero_subtitle']->content ?? '' }}</textarea>
                        <div class="form-text">Kosongkan jika tidak diperlukan.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Gambar Slider Hero</label>
                        <input type="file" class="form-control" name="hero_images[]" multiple accept="image/*">
                        <div class="form-text">Bisa pilih lebih dari satu gambar. Rekomendasi rasio 16:9 atau resolusi tinggi.</div>
                        
                        @if($heroImages->count() > 0)
                        <div class="mt-3 d-flex flex-wrap gap-2">
                            @foreach($heroImages as $img)
                                <div class="position-relative" style="width: 100px; height: 70px;">
                                    <img src="{{ asset($img->path) }}" class="img-thumbnail w-100 h-100 object-fit-cover">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle py-0 px-1 m-1 shadow-sm" style="line-height:1;" onclick="event.preventDefault(); document.getElementById('del-img-{{ $img->id }}').submit();"><i class="bi bi-x"></i></button>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary-custom">Visi & Misi</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Visi DKPP</label>
                        <input type="hidden" name="visi[title]" value="VISI">
                        <textarea class="form-control" name="visi[content]" rows="4" required>{{ $contents['visi']->content ?? '' }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Misi DKPP</label>
                        <input type="hidden" name="misi[title]" value="MISI">
                        <textarea class="form-control" name="misi[content]" rows="4" required>{{ $contents['misi']->content ?? '' }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary-custom">Tentang Kami</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Judul Tentang Kami</label>
                        <input type="text" class="form-control" name="tentang[title]" value="{{ $contents['tentang']->title ?? '' }}" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Konten Tentang Kami</label>
                        <textarea class="form-control" name="tentang[content]" rows="8" required>{{ $contents['tentang']->content ?? '' }}</textarea>
                        <div class="form-text">Mendukung format HTML dasar seperti <code>&lt;br&gt;</code> atau <code>&lt;strong&gt;</code>.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Gambar Slider Tentang Kami</label>
                        <input type="file" class="form-control" name="tentang_images[]" multiple accept="image/*">
                        <div class="form-text">Bisa pilih lebih dari satu gambar. Gambar akan berganti otomatis.</div>
                        
                        @if($tentangImages->count() > 0)
                        <div class="mt-3 d-flex flex-wrap gap-2">
                            @foreach($tentangImages as $img)
                                <div class="position-relative" style="width: 100px; height: 70px;">
                                    <img src="{{ asset($img->path) }}" class="img-thumbnail w-100 h-100 object-fit-cover">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle py-0 px-1 m-1 shadow-sm" style="line-height:1;" onclick="event.preventDefault(); document.getElementById('del-img-{{ $img->id }}').submit();"><i class="bi bi-x"></i></button>
                                </div>
                            @endforeach
                        </div>
                        @endif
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

@foreach($heroImages as $img)
<form id="del-img-{{ $img->id }}" action="{{ route('admin.beranda.image.destroy', $img->id) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endforeach

@foreach($tentangImages as $img)
<form id="del-img-{{ $img->id }}" action="{{ route('admin.beranda.image.destroy', $img->id) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endforeach

@endsection
