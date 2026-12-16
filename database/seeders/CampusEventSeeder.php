<?php

namespace Database\Seeders;

use App\Models\CampusEvent;
use Illuminate\Database\Seeder;

class CampusEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'slug' => 'simposium-nasional-transformasi-digital-pendidikan-tinggi',
                'title' => 'Simposium Nasional Transformasi Digital Pendidikan Tinggi',
                'start_date' => '2026-12-20',
                'time' => '09.00 – 16.00 WIB',
                'location' => 'Auditorium Utama Khatulistiwa',
                'organizer' => 'Fakultas Teknik & Sains',
                'poster' => 'images/event-symposium.svg',
                'excerpt' => 'Diskusi lintas kampus tentang strategi pembelajaran digital, tata kelola data, dan mutu pendidikan tinggi.',
                'description' => [
                    'Simposium Nasional Transformasi Digital Pendidikan Tinggi menghadirkan akademisi, praktisi teknologi, dan pemangku kebijakan untuk membahas arah digitalisasi kampus.',
                    'Agenda mencakup sesi pleno, lokakarya tata kelola data akademik, serta pameran solusi pembelajaran digital dari mitra industri.',
                    'Kegiatan terbuka bagi mahasiswa, dosen, dan pengelola perguruan tinggi dengan pendaftaran melalui panitia fakultas.',
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'expo-inovasi-mahasiswa-pameran-tugas-akhir',
                'title' => 'Expo Inovasi Mahasiswa & Pameran Tugas Akhir',
                'start_date' => '2027-01-08',
                'time' => '10.00 – 17.00 WIB',
                'location' => 'Gedung Student Center Lt. 1',
                'organizer' => 'Direktorat Kemahasiswaan',
                'poster' => 'images/event-expo.svg',
                'excerpt' => 'Pameran karya tugas akhir, prototipe riset, dan produk inovasi mahasiswa dari seluruh fakultas.',
                'description' => [
                    'Expo Inovasi Mahasiswa menjadi ruang temu antara mahasiswa, dosen, industri, dan masyarakat untuk melihat hasil pembelajaran berbasis proyek.',
                    'Lebih dari seratus karya tugas akhir dan prototipe riset akan dipamerkan, termasuk produk digital, desain, dan teknologi tepat guna.',
                    'Rangkaian acara juga menghadirkan sesi umpan balik bersama praktisi serta penilaian karya terbaik.',
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'kuliah-umum-ekonomi-hijau-pembangunan-berkelanjutan',
                'title' => 'Kuliah Umum: Ekonomi Hijau & Pembangunan Berkelanjutan',
                'start_date' => '2027-01-18',
                'time' => '13.30 – 15.30 WIB',
                'location' => 'Aula Fakultas Ekonomi & Bisnis',
                'organizer' => 'Fakultas Ekonomi & Bisnis',
                'poster' => 'images/event-green-economy.svg',
                'excerpt' => 'Kuliah umum tentang peluang ekonomi hijau, pembiayaan berkelanjutan, dan peran perguruan tinggi.',
                'description' => [
                    'Kuliah umum ini membahas transisi menuju ekonomi hijau serta peran perguruan tinggi dalam menyiapkan talenta dan riset yang relevan.',
                    'Pembicara akan membahas pembiayaan berkelanjutan, rantai pasok rendah karbon, dan pengembangan usaha berbasis komunitas.',
                    'Kegiatan terbuka untuk mahasiswa, dosen, dan mitra industri dengan kapasitas ruang terbatas.',
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'open-house-kampus-konsultasi-beasiswa',
                'title' => 'Open House Kampus & Konsultasi Beasiswa',
                'start_date' => '2027-01-24',
                'time' => '08.30 – 14.00 WIB',
                'location' => 'Gedung Rektorat & Student Center',
                'organizer' => 'Direktorat Admisi & Beasiswa',
                'poster' => 'images/event-open-house.svg',
                'excerpt' => 'Tur kampus, konsultasi program studi, dan informasi beasiswa bagi calon mahasiswa serta orang tua.',
                'description' => [
                    'Open House Kampus menghadirkan tur fasilitas, konsultasi program studi, dan sesi tanya jawab bersama dosen serta mahasiswa.',
                    'Calon mahasiswa dan orang tua dapat memperoleh informasi mengenai jalur pendaftaran, beasiswa, dan layanan pendukung pembelajaran.',
                    'Peserta diharapkan melakukan pendaftaran terlebih dahulu agar mendapatkan jadwal tur yang sesuai.',
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'rapat-koordinasi-pengelolaan-beasiswa-internal',
                'title' => 'Rapat Koordinasi Pengelolaan Beasiswa Internal',
                'start_date' => '2026-12-10',
                'time' => '09.00 – 11.00 WIB',
                'location' => 'Ruang Rapat Senat',
                'organizer' => 'Direktorat Admisi & Beasiswa',
                'poster' => 'images/event-inactive.svg',
                'excerpt' => 'Koordinasi internal panitia beasiswa untuk evaluasi dan penyusunan jadwal seleksi.',
                'description' => [
                    'Rapat koordinasi internal membahas evaluasi pelaksanaan beasiswa dan penyusunan jadwal seleksi berikutnya.',
                    'Agenda ini hanya diperuntukkan bagi panitia internal dan tidak dibuka untuk umum.',
                ],
                'is_active' => false,
            ],
        ];

        foreach ($events as $event) {
            CampusEvent::query()->updateOrCreate(
                ['slug' => $event['slug']],
                array_merge($event, [
                    'description' => implode("\n\n", $event['description']),
                ])
            );
        }
    }
}
