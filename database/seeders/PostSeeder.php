<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->orderBy('id')
            ->value('id');

        $news = [
            [
                'slug' => 'wisuda-angkatan-xxiv-kukuhkan-1420-lulusan-unggul',
                'title' => 'Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul',
                'category' => 'Akademik',
                'published_at' => '2026-12-15 08:00:00',
                'author' => 'Biro Humas & Protokoler',
                'image' => 'images/news-graduation.svg',
                'excerpt' => 'Sidang senat terbuka mengukuhkan lulusan dari delapan fakultas dengan 38 persen meraih predikat pujian.',
                'content' => [
                    'Universitas Lentera Khatulistiwa resmi menggelar Sidang Senat Terbuka Wisuda Sarjana, Magister, dan Doktor Angkatan XXIV di Auditorium Utama Khatulistiwa, Pontianak. Sebanyak 1.420 lulusan dari delapan fakultas dikukuhkan secara langsung oleh Rektor Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                    'Pada periode kelulusan tahun ini, tercatat 38 persen wisudawan berhasil meraih predikat pujian dengan rata-rata masa studi 3 tahun 10 bulan untuk program sarjana. Capaian tersebut mencerminkan efektivitas kurikulum berbasis proyek dan pendampingan riset sejak semester awal.',
                    'Dalam pidato pengukuhannya, Rektor berpesan agar para alumni senantiasa menjaga integritas keilmuan dan berkontribusi nyata dalam pembangunan berkelanjutan di tingkat daerah maupun nasional.',
                ],
            ],
            [
                'slug' => 'peresmian-laboratorium-energi-surya-terpadu-kalimantan',
                'title' => 'Peresmian Laboratorium Energi Surya Terpadu Kalimantan',
                'category' => 'Riset',
                'published_at' => '2026-12-12 09:00:00',
                'author' => 'Lembaga Penelitian & Pengabdian',
                'image' => 'images/news-solar-lab.svg',
                'excerpt' => 'Fasilitas riset mikrogrid baru ini mendukung pengembangan listrik bersih bagi kawasan pesisir dan pedalaman.',
                'content' => [
                    'Fakultas Teknik & Sains meresmikan Laboratorium Energi Surya Terpadu sebagai pusat riset mikrogrid dan penyimpanan daya bersih pertama di Kalimantan Barat.',
                    'Fasilitas ini dilengkapi panel fotovoltaik berkapasitas 120 kWp, sistem inverter hibrida, serta ruang pemantauan digital yang dapat diakses mahasiswa untuk penelitian tugas akhir maupun proyek kolaborasi industri.',
                    'Laboratorium akan menjadi bagian dari program riset energi terbarukan yang melibatkan dosen, mahasiswa, dan mitra pemerintah daerah.',
                ],
            ],
            [
                'slug' => 'program-pertukaran-peneliti-bersama-konsorsium-asean',
                'title' => 'Program Pertukaran Peneliti Bersama Konsorsium ASEAN',
                'category' => 'Kerjasama',
                'published_at' => '2026-12-09 10:00:00',
                'author' => 'Kantor Urusan Internasional',
                'image' => 'images/news-asean.svg',
                'excerpt' => 'Dua belas dosen dan mahasiswa pascasarjana terpilih mengikuti program riset bersama di tiga universitas mitra ASEAN.',
                'content' => [
                    'Sebanyak dua belas dosen dan mahasiswa pascasarjana Universitas Lentera Khatulistiwa terpilih mengikuti program riset bersama di tiga universitas mitra ASEAN selama satu semester.',
                    'Fokus penelitian mencakup bioteknologi tropis, ketahanan pangan lahan basah, dan tata kelola kota cerdas.',
                    'Program ini menjadi bagian dari komitmen internasionalisasi kampus dan penguatan jejaring riset lintas negara.',
                ],
            ],
            [
                'slug' => 'perpustakaan-pusat-luncurkan-repositori-skripsi-terbuka',
                'title' => 'Perpustakaan Pusat Luncurkan Repositori Skripsi Terbuka',
                'category' => 'Akademik',
                'published_at' => '2026-12-04 09:00:00',
                'author' => 'UPT Perpustakaan Pusat',
                'image' => 'images/news-library.svg',
                'excerpt' => 'Lebih dari 42.000 karya ilmiah kini dapat diakses terbuka oleh sivitas akademika dan peneliti eksternal.',
                'content' => [
                    'UPT Perpustakaan Pusat menghadirkan pembaruan sistem repositori institusi yang memudahkan pencarian karya ilmiah, tesis, dan disertasi berdasarkan topik dan fakultas.',
                    'Lebih dari 42.000 dokumen ilmiah kini dapat diakses secara terbuka oleh sivitas akademika maupun peneliti eksternal.',
                    'Repositori dilengkapi pencarian lanjutan, filter fakultas, serta tautan permanen untuk kebutuhan sitasi.',
                ],
            ],
            [
                'slug' => 'tim-robotika-khatulistiwa-raih-juara-kontes-nasional',
                'title' => 'Tim Robotika Khatulistiwa Raih Juara Kontes Nasional',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-12-01 11:00:00',
                'author' => 'Direktorat Kemahasiswaan',
                'image' => 'images/news-robotics.svg',
                'excerpt' => 'Tim Robotika Lentera meraih juara pertama kategori robot penyelamat otonom pada Kontes Robot Indonesia.',
                'content' => [
                    'Tim Robotika Lentera berhasil meraih juara pertama kategori robot penyelamat otonom pada Kontes Robot Indonesia tingkat nasional.',
                    'Keberhasilan ini merupakan hasil pengembangan algoritma navigasi berbasis visi komputer selama delapan bulan di bengkel inovasi mahasiswa.',
                    'Tim akan mewakili Indonesia pada kompetisi robotika regional tahun depan dengan dukungan pendampingan dosen dan mitra industri.',
                ],
            ],
            [
                'slug' => 'universitas-luncurkan-program-beasiswa-lentera-prestasi-2027',
                'title' => 'Universitas Luncurkan Program Beasiswa Lentera Prestasi 2027',
                'category' => 'Akademik',
                'published_at' => '2026-11-28 09:00:00',
                'author' => 'Direktorat Admisi & Beasiswa',
                'image' => 'images/news-scholarship.svg',
                'excerpt' => 'Beasiswa penuh diperuntukkan bagi mahasiswa berprestasi dengan IPK minimal 3,50 dan aktif dalam kegiatan kemahasiswaan.',
                'content' => [
                    'Universitas Lentera Khatulistiwa membuka pendaftaran Beasiswa Lentera Prestasi 2027 bagi mahasiswa semester 3 sampai 7.',
                    'Program ini mencakup bantuan biaya pendidikan, tunjangan penelitian, serta pendampingan karier bersama mitra industri.',
                    'Pendaftaran dilakukan secara daring melalui portal layanan akademik kampus hingga akhir Januari 2027.',
                ],
            ],
            [
                'slug' => 'pusat-studi-ekologi-tropis-kembangkan-kampus-rendah-emisi',
                'title' => 'Pusat Studi Ekologi Tropis Kembangkan Kampus Rendah Emisi',
                'category' => 'Riset',
                'published_at' => '2026-11-22 09:00:00',
                'author' => 'Pusat Studi Ekologi Tropis',
                'image' => 'images/news-ecology.svg',
                'excerpt' => 'Program riset bersama mahasiswa memetakan jejak karbon kampus dan merancang solusi transportasi yang lebih bersih.',
                'content' => [
                    'Pusat Studi Ekologi Tropis memulai program pemetaan jejak karbon kampus yang melibatkan mahasiswa dari berbagai program studi.',
                    'Hasil pemetaan akan digunakan untuk merancang kebijakan transportasi, pengelolaan limbah, dan efisiensi energi di lingkungan kampus.',
                    'Program ini juga membuka ruang kolaborasi dengan pemerintah daerah dan komunitas sekitar untuk pengembangan kampus rendah emisi.',
                ],
            ],
            [
                'slug' => 'fakultas-ilmu-kesehatan-jalin-kerja-sama-layanan-primer',
                'title' => 'Fakultas Ilmu Kesehatan Jalin Kerja Sama Layanan Primer',
                'category' => 'Kerjasama',
                'published_at' => '2026-11-18 09:00:00',
                'author' => 'Fakultas Ilmu Kesehatan',
                'image' => 'images/news-health.svg',
                'excerpt' => 'Kerja sama ini memperkuat praktik mahasiswa di puskesmas dan layanan kesehatan masyarakat di Kalimantan Barat.',
                'content' => [
                    'Fakultas Ilmu Kesehatan menandatangani kerja sama dengan jaringan puskesmas di Kalimantan Barat untuk penguatan praktik lapangan mahasiswa.',
                    'Mahasiswa akan terlibat dalam program promotif dan preventif, pendampingan keluarga, serta edukasi kesehatan masyarakat.',
                    'Kerja sama ini diharapkan mempercepat transfer pengetahuan dan meningkatkan kualitas layanan kesehatan primer di daerah.',
                ],
            ],
            [
                'slug' => 'mahasiswa-ilmu-komunikasi-raih-penghargaan-kampanye-publik',
                'title' => 'Mahasiswa Ilmu Komunikasi Raih Penghargaan Kampanye Publik',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-11-10 09:00:00',
                'author' => 'Program Studi Ilmu Komunikasi',
                'image' => 'images/news-communication.svg',
                'excerpt' => 'Kampanye literasi digital mahasiswa ULK mendapat apresiasi pada ajang komunikasi publik tingkat nasional.',
                'content' => [
                    'Tim mahasiswa Program Studi Ilmu Komunikasi meraih penghargaan kategori kampanye publik pada ajang komunikasi tingkat nasional.',
                    'Karya yang dilombakan mengangkat tema literasi digital untuk pelajar di kawasan pesisir Kalimantan Barat.',
                    'Program kampanye akan dilanjutkan sebagai kegiatan pengabdian masyarakat bersama sekolah mitra.',
                ],
            ],
        ];

        foreach ($news as $article) {
            Post::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'user_id' => $adminId,
                    'type' => Post::TYPE_NEWS,
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'badge' => null,
                    'variant' => null,
                    'author' => $article['author'],
                    'excerpt' => $article['excerpt'],
                    'content' => implode("\n\n", $article['content']),
                    'image' => $article['image'],
                    'published_at' => $article['published_at'],
                    'is_published' => true,
                ]
            );
        }

        $announcements = [
            [
                'slug' => 'jadwal-registrasi-ulang-pengisian-krs-semester-genap-2026-2027',
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap 2026/2027',
                'badge' => 'Penting',
                'variant' => 'gold',
                'published_at' => '2026-12-14 08:00:00',
                'excerpt' => 'Pengisian Kartu Rencana Studi dibuka mulai 12 hingga 24 Januari 2027 melalui SIAKAD.',
            ],
            [
                'slug' => 'pembukaan-pendaftaran-beasiswa-lentera-prestasi-tahun-2027',
                'title' => 'Pembukaan Pendaftaran Beasiswa Lentera Prestasi Tahun 2027',
                'badge' => 'Beasiswa',
                'variant' => 'success',
                'published_at' => '2026-12-10 08:00:00',
                'excerpt' => 'Penerimaan berkas daring dibuka bagi mahasiswa semester 3 sampai 7 dengan IPK minimal 3,50.',
            ],
            [
                'slug' => 'pelayanan-terpadu-perpustakaan-selama-libur-akhir-tahun',
                'title' => 'Pelayanan Terpadu Perpustakaan Selama Libur Akhir Tahun',
                'badge' => 'Akademik',
                'variant' => 'neutral',
                'published_at' => '2026-12-05 08:00:00',
                'excerpt' => 'Layanan peminjaman luring tutup pada 25–26 Desember 2026; akses e-journal tetap beroperasi 24 jam.',
            ],
        ];

        foreach ($announcements as $announcement) {
            Post::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'user_id' => $adminId,
                    'type' => Post::TYPE_ANNOUNCEMENT,
                    'title' => $announcement['title'],
                    'category' => null,
                    'badge' => $announcement['badge'],
                    'variant' => $announcement['variant'],
                    'author' => 'Biro Humas & Protokoler',
                    'excerpt' => $announcement['excerpt'],
                    'content' => $announcement['excerpt'],
                    'image' => null,
                    'published_at' => $announcement['published_at'],
                    'is_published' => true,
                ]
            );
        }
    }
}
