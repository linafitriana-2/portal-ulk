<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Pusat & Ruang Baca Digital',
                'icon' => 'book-open',
                'image' => 'images/facility-library.svg',
                'summary' => 'Koleksi cetak dan digital yang lengkap untuk mendukung pembelajaran, riset, dan literasi informasi.',
                'features' => [
                    '180.000+ judul buku dan karya ilmiah',
                    'Akses 45 pangkalan data jurnal internasional',
                    'Ruang diskusi dan bilik belajar mandiri',
                ],
            ],
            [
                'name' => 'Laboratorium Riset Terpadu',
                'icon' => 'flask',
                'image' => 'images/facility-lab.svg',
                'summary' => 'Laboratorium lintas disiplin untuk pengujian material, komputasi, energi terbarukan, dan riset lingkungan.',
                'features' => [
                    'Peralatan uji material dan energi terbarukan',
                    'Laboratorium komputer berkinerja tinggi',
                    'Pendampingan teknis untuk tugas akhir',
                ],
            ],
            [
                'name' => 'Auditorium & Kompleks Olahraga',
                'icon' => 'stadium',
                'image' => 'images/facility-auditorium.svg',
                'summary' => 'Ruang kegiatan akademik berskala besar serta arena olahraga untuk pengembangan bakat dan kebugaran.',
                'features' => [
                    'Auditorium berkapasitas 2.500 kursi',
                    'Lapangan dan gedung olahraga terstandar',
                    'Fasilitas pendukung kegiatan mahasiswa',
                ],
            ],
            [
                'name' => 'Klinik Kampus & Pusat Konseling',
                'icon' => 'heart-pulse',
                'image' => 'images/facility-clinic.svg',
                'summary' => 'Layanan kesehatan dasar dan pendampingan psikologis yang mudah diakses oleh seluruh sivitas akademika.',
                'features' => [
                    'Pemeriksaan kesehatan dasar',
                    'Konseling individu dan kelompok',
                    'Rujukan layanan kesehatan mitra',
                ],
            ],
            [
                'name' => 'Inkubator Bisnis & Ruang Kolaborasi',
                'icon' => 'briefcase',
                'image' => 'images/facility-incubator.svg',
                'summary' => 'Ruang kerja bersama untuk mengembangkan ide usaha, prototipe, dan kolaborasi mahasiswa dengan mitra industri.',
                'features' => [
                    'Ruang kerja bersama dan studio prototipe',
                    'Pendampingan usaha dan validasi ide',
                    'Akses jejaring mitra industri',
                ],
            ],
        ];

        foreach ($facilities as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => Str::slug($facility['name'])],
                array_merge($facility, [
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ])
            );
        }
    }
}
