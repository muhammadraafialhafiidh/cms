<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::create([
            'alamat' => 'Jl. Jend. Gatot Soebroto No. 108 Purwokerto, Kode Pos 53116',
            'telepon' => '(0281) 636149',
            'fax' => '(0281) 636149',
            'email' => 'dkpp@banyumaskab.go.id',
            'kontak_langsung' => '0851-7170-6211',
            'whatsapp' => '08112626116',
            'link_lapak_aduan' => '#',
            'link_susanmas' => 'http://susanmas.banyumaskab.go.id?unit=dinas_ketahanan_pangan_dan_perikanan_(baru)',
            'link_instagram' => '#',
            'link_twitter' => '#',
            'link_facebook' => '#',
        ]);
    }
}
