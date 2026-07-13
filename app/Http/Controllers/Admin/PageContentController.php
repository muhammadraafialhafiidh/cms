<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageContentController extends Controller
{
    public function edit()
    {
        $contents = PageContent::where('page_slug', 'beranda')->get()->keyBy('section_key');
        $heroImages = Media::where('type', 'beranda_hero')->get();
        $tentangImages = Media::where('type', 'beranda_tentang')->get();
        
        return view('admin.beranda.edit', compact('contents', 'heroImages', 'tentangImages'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method', 'hero_images', 'tentang_images');

        foreach ($data as $key => $contentArray) {
            $pageContent = PageContent::where('page_slug', 'beranda')
                ->where('section_key', $key)
                ->first();

            if ($pageContent && is_array($contentArray)) {
                $pageContent->update([
                    'title' => $contentArray['title'] ?? $pageContent->title,
                    'content' => $contentArray['content'] ?? $pageContent->content,
                    'updated_by' => auth()->id()
                ]);
            }
        }

        // Handle Hero Images
        if ($request->hasFile('hero_images')) {
            foreach ($request->file('hero_images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('beranda', $filename, 'public');
                
                Media::create([
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'path' => 'storage/beranda/' . $filename,
                    'type' => 'beranda_hero',
                    'uploaded_by' => auth()->id()
                ]);
            }
        }

        // Handle Tentang Images
        if ($request->hasFile('tentang_images')) {
            foreach ($request->file('tentang_images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('beranda', $filename, 'public');
                
                Media::create([
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'path' => 'storage/beranda/' . $filename,
                    'type' => 'beranda_tentang',
                    'uploaded_by' => auth()->id()
                ]);
            }
        }

        return redirect()->route('admin.beranda.edit')->with('success', 'Konten beranda berhasil diperbarui.');
    }

    public function destroyImage(Media $media)
    {
        $storagePath = str_replace('storage/', '', $media->path);
        if (Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->delete($storagePath);
        }
        $media->delete();
        
        return redirect()->route('admin.beranda.edit')->with('success', 'Gambar berhasil dihapus.');
    }
}
