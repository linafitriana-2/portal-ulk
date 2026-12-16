<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'quote' => 'Pembelajaran berbasis riset di Fakultas Teknik memberi saya landasan kuat saat memimpin proyek jaringan kelistrikan di Kalimantan. Dosen pembimbing selalu terbuka untuk diskusi ilmiah.',
                'name' => 'Aditya Pratama, S.T.',
                'meta' => 'Alumni Teknik Elektro 2022 · Insinyur Sistem Energi',
                'initials' => 'AP',
                'accent' => 'primary',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'quote' => 'Program pertukaran mahasiswa dan fasilitas perpustakaan digital sangat membantu saya menyelesaikan publikasi ilmiah pertama di tingkat sarjana. Suasana kampusnya tertib dan kondusif.',
                'name' => 'Nadia Kusuma',
                'meta' => 'Mahasiswa Semester 7 · Ekonomi Pembangunan',
                'initials' => 'NK',
                'accent' => 'gold',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
