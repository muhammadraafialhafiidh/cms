<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::with('bidang')->orderBy('bidang_id')->orderBy('urutan')->get();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        $bidangs = Bidang::orderBy('urutan')->get();
        return view('admin.layanan.create', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bidang_id' => 'required|exists:bidangs,id',
            'nama_layanan' => 'required|string|max:255',
            'persyaratan' => 'nullable|string',
            'prosedur' => 'nullable|string',
            'jangka_waktu' => 'nullable|string|max:255',
            'biaya' => 'nullable|string|max:255',
            'produk_layanan' => 'nullable|string|max:255',
            'info_pengaduan' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_layanan);
        $data['is_active'] = $request->has('is_active');
        $maxUrutan = Layanan::max('urutan');
        $data['urutan'] = $maxUrutan ? $maxUrutan + 1 : 1;
        $data['is_active'] = $request->has('is_active');

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        $bidangs = Bidang::orderBy('urutan')->get();
        return view('admin.layanan.edit', compact('layanan', 'bidangs'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'bidang_id' => 'required|exists:bidangs,id',
            'nama_layanan' => 'required|string|max:255',
            'persyaratan' => 'nullable|string',
            'prosedur' => 'nullable|string',
            'jangka_waktu' => 'nullable|string|max:255',
            'biaya' => 'nullable|string|max:255',
            'produk_layanan' => 'nullable|string|max:255',
            'info_pengaduan' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_layanan);
        $data['is_active'] = $request->has('is_active');

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'exists:layanans,id',
        ]);

        foreach ($request->order as $index => $id) {
            Layanan::where('id', $id)->update(['urutan' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
