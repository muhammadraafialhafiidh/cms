<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bidang;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        $bidangs = [
            ['nama_bidang' => 'Penganekaragaman dan Keamanan Pangan', 'slug' => 'penganekaragaman-dan-keamanan-pangan', 'urutan' => 1],
            ['nama_bidang' => 'Ketersediaan dan Stabilisasi Pangan', 'slug' => 'ketersediaan-dan-stabilisasi-pangan', 'urutan' => 2],
            ['nama_bidang' => 'Penanganan Kerawanan Pangan', 'slug' => 'penanganan-kerawanan-pangan', 'urutan' => 3],
            ['nama_bidang' => 'Perikanan', 'slug' => 'perikanan', 'urutan' => 4],
            ['nama_bidang' => 'UPTD PBAT', 'slug' => 'uptd-pbat', 'urutan' => 5],
        ];

        foreach ($bidangs as $bidang) {
            Bidang::create($bidang);
        }
    }
}
