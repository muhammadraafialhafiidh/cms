<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PageContent;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            ['page_slug' => 'beranda', 'section_key' => 'hero_title', 'title' => 'Hero Title', 'content' => 'Dinas Ketahanan Pangan dan Perikanan Kabupaten Banyumas'],
            ['page_slug' => 'beranda', 'section_key' => 'hero_subtitle', 'title' => 'Hero Subtitle', 'content' => 'Melayani dengan Profesional dan Transparan'],
            ['page_slug' => 'beranda', 'section_key' => 'tentang', 'title' => 'Tentang Kami', 'content' => 'Portal informasi layanan publik berbasis web untuk Dinas Ketahanan Pangan dan Perikanan (DKPP) Kabupaten Banyumas.'],
            ['page_slug' => 'beranda', 'section_key' => 'visi', 'title' => 'Visi', 'content' => 'Visi DKPP Banyumas...'],
            ['page_slug' => 'beranda', 'section_key' => 'misi', 'title' => 'Misi', 'content' => 'Misi DKPP Banyumas...'],
        ];

        foreach ($contents as $content) {
            PageContent::create($content);
        }
    }
}
