<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Bidang;
use App\Models\Contact;
use App\Models\PageContent;

class PublicController extends Controller
{
    public function beranda()
    {
        $contents = PageContent::where('page_slug', 'beranda')->get()->keyBy('section_key');
        $layananUnggulan = Layanan::where('is_active', true)->orderBy('urutan')->limit(6)->get();
        $totalLayanan = Layanan::where('is_active', true)->count();
        $totalBidang = Bidang::count();
        
        $heroImages = \App\Models\Media::where('type', 'beranda_hero')->get();
        $tentangImages = \App\Models\Media::where('type', 'beranda_tentang')->get();
        
        return view('public.beranda', compact('contents', 'layananUnggulan', 'totalLayanan', 'totalBidang', 'heroImages', 'tentangImages'));
    }

    public function layanan(Request $request)
    {
        $bidangs = Bidang::orderBy('urutan')->get();
        $layanans = Layanan::where('is_active', true)->orderBy('urutan')->get();
        
        return view('public.layanan', compact('bidangs', 'layanans'));
    }

    public function detailLayanan($slug)
    {
        $layanan = Layanan::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $layananTerkait = Layanan::where('bidang_id', $layanan->bidang_id)
            ->where('id', '!=', $layanan->id)
            ->where('is_active', true)
            ->limit(5)->get();
            
        return view('public.layanan-detail', compact('layanan', 'layananTerkait'));
    }

    public function kontak()
    {
        $kontak = Contact::first();
        return view('public.kontak', compact('kontak'));
    }
}
