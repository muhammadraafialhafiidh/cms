<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Layanan;
use App\Models\Bidang;
use Illuminate\Support\Str;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $bidang1 = Bidang::where('slug', 'penganekaragaman-dan-keamanan-pangan')->first()->id;
        $bidang2 = Bidang::where('slug', 'ketersediaan-dan-stabilisasi-pangan')->first()->id;
        $bidang3 = Bidang::where('slug', 'penanganan-kerawanan-pangan')->first()->id;
        $bidang4 = Bidang::where('slug', 'perikanan')->first()->id;
        $bidang5 = Bidang::where('slug', 'uptd-pbat')->first()->id;

        $layanans = [
            ['bidang_id' => $bidang1, 'nama_layanan' => 'Registrasi PSAT PDUK (Pangan Segar Asal Tumbuhan – Produksi Dalam Negeri Usaha Kecil)', 'icon' => 'bi-shield-check'],
            ['bidang_id' => $bidang1, 'nama_layanan' => 'Penerbitan Rekomendasi Sertifikasi Kelayakan Pengolahan (SKP)', 'icon' => 'bi-shield-check'],
            ['bidang_id' => $bidang1, 'nama_layanan' => 'Uji Pangan Segar Asal Tumbuhan (PSAT PDUK) dan Pangan Segar Asal Ikan (PSAI)', 'icon' => 'bi-shield-check'],
            ['bidang_id' => $bidang2, 'nama_layanan' => 'Gerakan Pangan Murah (GPM)', 'icon' => 'bi-basket'],
            ['bidang_id' => $bidang3, 'nama_layanan' => 'Intervensi Kewaspadaan Pangan dan Gizi', 'icon' => 'bi-people'],
            ['bidang_id' => $bidang3, 'nama_layanan' => 'Penyaluran Beras Cadangan Pangan Pemerintah Daerah (CPPD)', 'icon' => 'bi-people'],
            ['bidang_id' => $bidang4, 'nama_layanan' => 'Pendampingan Cara Pembenihan Ikan yang Baik (CPIB)', 'icon' => 'bi-water'],
            ['bidang_id' => $bidang4, 'nama_layanan' => 'Pendampingan Cara Budidaya Ikan yang Baik (CBIB)', 'icon' => 'bi-water'],
            ['bidang_id' => $bidang4, 'nama_layanan' => 'Penerbitan Surat Tanda Daftar Kelompok Perikanan (STDK)', 'icon' => 'bi-water'],
            ['bidang_id' => $bidang4, 'nama_layanan' => 'Pemeriksaan Kualitas Air Perikanan', 'icon' => 'bi-water'],
            ['bidang_id' => $bidang4, 'nama_layanan' => 'Pemeriksaan Hama dan Penyakit Ikan', 'icon' => 'bi-water'],
            ['bidang_id' => $bidang5, 'nama_layanan' => 'Penjualan Benih Ikan', 'icon' => 'bi-egg'],
        ];

        $urutan = 1;
        foreach ($layanans as $layanan) {
            $layanan['slug'] = Str::slug($layanan['nama_layanan']);
            $layanan['persyaratan'] = 'Persyaratan standar';
            $layanan['prosedur'] = "1. Langkah pertama\n2. Langkah kedua";
            $layanan['jangka_waktu'] = '3 Hari Kerja';
            $layanan['biaya'] = 'Gratis';
            $layanan['produk_layanan'] = 'Dokumen/Sertifikat';
            $layanan['info_pengaduan'] = 'Lapak Aduan Banyumas: 08112626116';
            $layanan['is_active'] = true;
            $layanan['urutan'] = $urutan++;
            Layanan::create($layanan);
        }
    }
}
