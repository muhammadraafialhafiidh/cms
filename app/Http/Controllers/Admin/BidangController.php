<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::orderBy('urutan')->get();
        return view('admin.bidang.index', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        $maxUrutan = Bidang::max('urutan');

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'slug' => Str::slug($request->nama_bidang),
            'urutan' => $maxUrutan ? $maxUrutan + 1 : 1,
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'slug' => Str::slug($request->nama_bidang),
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        $bidang->delete();
        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'exists:bidangs,id',
        ]);

        foreach ($request->order as $index => $id) {
            Bidang::where('id', $id)->update(['urutan' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
