<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Terakreditasi Unggul BAN-PT',
                'title' => 'Membangun Generasi Cendekia dari Jantung Khatulistiwa',
                'description' => 'Universitas Lentera Khatulistiwa memadukan riset berkelas internasional, pengabdian masyarakat berkelanjutan, dan pendidikan karakter untuk mencetak pemimpin masa depan bangsa.',
                'image' => 'images/hero-campus-main.svg',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => '/program-studi',
                'secondary_label' => 'Berita Kampus',
                'secondary_url' => '/berita',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'badge' => 'Inovasi & Riset 2026',
                'title' => 'Pusat Riset Energi Terbarukan dan Ekologi Tropis',
                'description' => 'Kolaborasi lintas fakultas bersama mitra industri dan universitas dunia menghadirkan solusi nyata bagi ketahanan energi dan kelestarian lingkungan Nusantara.',
                'image' => 'images/hero-campus-research.svg',
                'primary_label' => 'Baca Laporan Riset',
                'primary_url' => '/berita?kategori=Riset',
                'secondary_label' => 'Lihat Agenda',
                'secondary_url' => '/agenda',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'badge' => 'Kampus Hijau & Berkelanjutan',
                'title' => 'Ruang Belajar Modern yang Terhubung dengan Masyarakat',
                'description' => 'Fasilitas akademik, laboratorium, dan ruang kolaborasi dirancang untuk mendukung pembelajaran berbasis proyek serta pengabdian yang berdampak langsung.',
                'image' => 'images/hero-campus-community.svg',
                'primary_label' => 'Kenali Fasilitas Kampus',
                'primary_url' => '/fasilitas',
                'secondary_label' => 'Profil Universitas',
                'secondary_url' => '/profil',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(['title' => $slide['title']], $slide);
        }
    }
}
