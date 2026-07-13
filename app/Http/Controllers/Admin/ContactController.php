<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function edit()
    {
        $kontak = Contact::first();
        if (!$kontak) {
            $kontak = Contact::create([]);
        }
        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:255',
            'fax' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'kontak_langsung' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'map_embed' => 'nullable|string',
            'link_lapak_aduan' => 'nullable|string|max:255',
            'link_susanmas' => 'nullable|string|max:255',
            'link_instagram' => 'nullable|string|max:255',
            'link_facebook' => 'nullable|string|max:255',
            'link_twitter' => 'nullable|string|max:255',
        ]);

        $kontak = Contact::first();
        if ($kontak) {
            $data = $request->all();
            
            // Ekstrak URL jika user menempelkan seluruh kode <iframe>
            if (!empty($data['map_embed']) && preg_match('/src="([^"]+)"/', $data['map_embed'], $matches)) {
                $data['map_embed'] = $matches[1];
            }
            
            $data['updated_by'] = auth()->id();
            $kontak->update($data);
        }

        return redirect()->route('admin.kontak.edit')->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}
