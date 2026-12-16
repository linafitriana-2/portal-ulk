<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        return $this->render('public.home', [
            'heroSlides' => $this->heroSlides(),
            'rector' => $this->rector(),
            'stats' => $this->stats(),
            'latestNews' => array_slice($this->news(), 0, 2),
            'announcements' => $this->announcements(),
            'events' => array_slice($this->activeEvents(), 0, 3),
            'studyPrograms' => $this->studyProgramClusters(),
            'facilities' => array_slice($this->facilityItems(), 0, 3),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile(): View
    {
        return $this->render('public.profile', [
            'rector' => $this->rector(),
            'stats' => $this->stats(),
            'vision' => 'Menjadi universitas unggul yang berkarakter, berdaya saing global, dan berkontribusi nyata bagi pembangunan berkelanjutan di kawasan Khatulistiwa.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan relevan dengan kebutuhan zaman.',
                'Mengembangkan riset dan inovasi yang berdampak bagi masyarakat, industri, dan pelestarian lingkungan.',
                'Memperkuat pengabdian kepada masyarakat melalui kolaborasi lintas sektor dan kearifan lokal.',
                'Membangun tata kelola kampus yang transparan, akuntabel, dan berorientasi pada pelayanan.',
            ],
            'facts' => [
                ['label' => 'Akreditasi Institusi', 'value' => 'Unggul'],
                ['label' => 'Fakultas', 'value' => '4 Fakultas'],
                ['label' => 'Program Studi', 'value' => '17 Program Studi'],
                ['label' => 'Lokasi Kampus', 'value' => 'Pontianak, Kalimantan Barat'],
            ],
        ]);
    }

    public function studyPrograms(): View
    {
        $studyPrograms = $this->studyProgramClusters();

        return $this->render('public.study-programs', [
            'studyPrograms' => $studyPrograms,
            'totalPrograms' => array_sum(array_map(
                fn (array $cluster): int => count($cluster['programs']),
                $studyPrograms
            )),
        ]);
    }

    public function facilities(): View
    {
        return $this->render('public.facilities', [
            'facilities' => $this->facilityItems(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $categories = ['Semua', 'Akademik', 'Riset', 'Kerjasama', 'Kemahasiswaan'];
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');

        if (! in_array($category, $categories, true)) {
            $category = 'Semua';
        }

        $filteredNews = collect($this->news())
            ->when($search !== '', function ($collection) use ($search) {
                $needle = Str::lower($search);

                return $collection->filter(fn (array $article): bool => Str::contains(
                    Str::lower($article['title'].' '.$article['excerpt'].' '.$article['category']),
                    $needle
                ));
            })
            ->when($category !== 'Semua', fn ($collection) => $collection->where('category', $category))
            ->values();

        $perPage = 6;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $news = new LengthAwarePaginator(
            $filteredNews->forPage($page, $perPage)->values(),
            $filteredNews->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return $this->render('public.news.index', [
            'news' => $news,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'totalNews' => $filteredNews->count(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $article = collect($this->news())->firstWhere('slug', $slug);

        abort_if($article === null, 404);

        $relatedNews = collect($this->news())
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return $this->render('public.news.show', [
            'article' => $article,
            'relatedNews' => $relatedNews,
        ]);
    }

    public function eventsIndex(): View
    {
        return $this->render('public.events.index', [
            'events' => $this->activeEvents(),
        ]);
    }

    public function eventsShow(string $slug): View
    {
        $event = collect($this->activeEvents())->firstWhere('slug', $slug);

        abort_if($event === null, 404);

        $otherEvents = collect($this->activeEvents())
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return $this->render('public.events.show', [
            'event' => $event,
            'otherEvents' => $otherEvents,
        ]);
    }

    private function render(string $view, array $data = []): View
    {
        return view($view, array_merge([
            'institution' => $this->institution(),
        ], $data));
    }

    private function institution(): array
    {
        return [
            'name' => 'Universitas Lentera Khatulistiwa',
            'short_name' => 'ULK',
            'tagline' => 'Unggul · Berkarakter · Mendunia',
            'address' => 'Jl. Khatulistiwa Raya No. 1, Pontianak 78124, Kalimantan Barat',
            'phone' => '(0561) 740-2100',
            'email' => 'humas@lenterakhatulistiwa.ac.id',
            'accreditation' => 'Terakreditasi Unggul BAN-PT',
        ];
    }

    private function stats(): array
    {
        return [
            ['value' => '18.450', 'label' => 'Mahasiswa Aktif'],
            ['value' => '17', 'label' => 'Program Studi'],
            ['value' => '620+', 'label' => 'Dosen & Peneliti'],
        ];
    }

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'Terakreditasi Unggul BAN-PT',
                'title' => 'Membangun Generasi Cendekia dari Jantung Khatulistiwa',
                'description' => 'Universitas Lentera Khatulistiwa memadukan riset berkelas internasional, pengabdian masyarakat berkelanjutan, dan pendidikan karakter untuk mencetak pemimpin masa depan bangsa.',
                'image' => 'images/hero-campus-main.svg',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => route('public.study-programs'),
                'secondary_label' => 'Berita Kampus',
                'secondary_url' => route('public.news.index'),
            ],
            [
                'badge' => 'Inovasi & Riset 2026',
                'title' => 'Pusat Riset Energi Terbarukan dan Ekologi Tropis',
                'description' => 'Kolaborasi lintas fakultas bersama mitra industri dan universitas dunia menghadirkan solusi nyata bagi ketahanan energi dan kelestarian lingkungan Nusantara.',
                'image' => 'images/hero-campus-research.svg',
                'primary_label' => 'Baca Laporan Riset',
                'primary_url' => route('public.news.index', ['kategori' => 'Riset']),
                'secondary_label' => 'Lihat Agenda',
                'secondary_url' => route('public.events.index'),
            ],
            [
                'badge' => 'Kampus Hijau & Berkelanjutan',
                'title' => 'Ruang Belajar Modern yang Terhubung dengan Masyarakat',
                'description' => 'Fasilitas akademik, laboratorium, dan ruang kolaborasi dirancang untuk mendukung pembelajaran berbasis proyek serta pengabdian yang berdampak langsung.',
                'image' => 'images/hero-campus-community.svg',
                'primary_label' => 'Kenali Fasilitas Kampus',
                'primary_url' => route('public.facilities'),
                'secondary_label' => 'Profil Universitas',
                'secondary_url' => route('public.profile'),
            ],
        ];
    }

    private function rector(): array
    {
        return [
            'name' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
            'role' => 'Rektor Universitas Lentera Khatulistiwa',
            'image' => 'images/rector-portrait.svg',
            'greeting_title' => 'Menjaga Tradisi Keilmuan, Menjawab Tantangan Zaman',
            'quote' => 'Selamat datang di portal resmi Universitas Lentera Khatulistiwa. Kami berkomitmen menyediakan ekosistem pendidikan tinggi yang inklusif, riset yang berdampak langsung bagi masyarakat, serta tata kelola kampus yang transparan dan akuntabel.',
        ];
    }

    private function news(): array
    {
        $articles = [
            [
                'slug' => 'wisuda-angkatan-xxiv-kukuhkan-1420-lulusan-unggul',
                'title' => 'Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul',
                'category' => 'Akademik',
                'published_at' => '2026-12-15',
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
                'published_at' => '2026-12-12',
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
                'published_at' => '2026-12-09',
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
                'published_at' => '2026-12-04',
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
                'published_at' => '2026-12-01',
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
                'published_at' => '2026-11-28',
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
                'published_at' => '2026-11-22',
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
                'published_at' => '2026-11-18',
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
                'published_at' => '2026-11-10',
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

        return array_map(fn (array $article): array => array_merge($article, [
            'date_label' => $this->formatDate($article['published_at']),
            'date_short' => $this->formatDate($article['published_at'], true),
        ]), $articles);
    }

    private function announcements(): array
    {
        return [
            [
                'badge' => 'Penting',
                'variant' => 'gold',
                'date' => '14 Des 2026',
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap 2026/2027',
                'excerpt' => 'Pengisian Kartu Rencana Studi dibuka mulai 12 hingga 24 Januari 2027 melalui SIAKAD.',
            ],
            [
                'badge' => 'Beasiswa',
                'variant' => 'success',
                'date' => '10 Des 2026',
                'title' => 'Pembukaan Pendaftaran Beasiswa Lentera Prestasi Tahun 2027',
                'excerpt' => 'Penerimaan berkas daring dibuka bagi mahasiswa semester 3 sampai 7 dengan IPK minimal 3,50.',
            ],
            [
                'badge' => 'Akademik',
                'variant' => 'neutral',
                'date' => '05 Des 2026',
                'title' => 'Pelayanan Terpadu Perpustakaan Selama Libur Akhir Tahun',
                'excerpt' => 'Layanan peminjaman luring tutup pada 25–26 Desember 2026; akses e-journal tetap beroperasi 24 jam.',
            ],
        ];
    }

    private function events(): array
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

        return array_map(fn (array $event): array => array_merge($event, [
            'date_label' => $this->formatDate($event['start_date']),
            'date_short' => $this->formatDate($event['start_date'], true),
            'day' => date('j', strtotime($event['start_date'])),
            'month_short' => $this->monthName((int) date('n', strtotime($event['start_date'])), true),
        ]), $events);
    }

    private function activeEvents(): array
    {
        return collect($this->events())
            ->where('is_active', true)
            ->sortBy('start_date')
            ->values()
            ->all();
    }

    private function studyProgramClusters(): array
    {
        $clusters = [
            [
                'name' => 'Teknik & Sains',
                'icon' => 'cpu',
                'summary' => 'Pengembangan teknologi, rekayasa, dan ilmu dasar untuk menjawab kebutuhan industri dan lingkungan.',
                'programs' => [
                    ['name' => 'Informatika', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Teknik Elektro', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Teknik Sipil', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Arsitektur', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Ilmu Lingkungan', 'degree' => 'S2', 'accreditation' => 'Unggul'],
                ],
            ],
            [
                'name' => 'Ekonomi & Bisnis',
                'icon' => 'trending-up',
                'summary' => 'Pendidikan ekonomi, manajemen, dan bisnis digital dengan penekanan pada keberlanjutan dan praktik industri.',
                'programs' => [
                    ['name' => 'Manajemen', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Akuntansi', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Ekonomi Pembangunan', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Bisnis Digital', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
            [
                'name' => 'Hukum & Sosial',
                'icon' => 'scale',
                'summary' => 'Kajian hukum, kebijakan publik, komunikasi, dan hubungan internasional untuk tata kelola masyarakat yang adil.',
                'programs' => [
                    ['name' => 'Ilmu Hukum', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Administrasi Publik', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Ilmu Komunikasi', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Hubungan Internasional', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
            [
                'name' => 'Ilmu Kesehatan',
                'icon' => 'heart-pulse',
                'summary' => 'Pendidikan kesehatan yang berorientasi pada pelayanan primer, riset klinis, dan kesehatan masyarakat.',
                'programs' => [
                    ['name' => 'Kedokteran', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Farmasi Klinis', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Ilmu Keperawatan', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Kesehatan Masyarakat', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
        ];

        return array_map(fn (array $cluster): array => array_merge($cluster, [
            'program_count' => count($cluster['programs']),
        ]), $clusters);
    }

    private function facilityItems(): array
    {
        return [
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
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Pembelajaran berbasis riset di Fakultas Teknik memberi saya landasan kuat saat memimpin proyek jaringan kelistrikan di Kalimantan. Dosen pembimbing selalu terbuka untuk diskusi ilmiah.',
                'name' => 'Aditya Pratama, S.T.',
                'meta' => 'Alumni Teknik Elektro 2022 · Insinyur Sistem Energi',
                'initials' => 'AP',
                'accent' => 'primary',
            ],
            [
                'quote' => 'Program pertukaran mahasiswa dan fasilitas perpustakaan digital sangat membantu saya menyelesaikan publikasi ilmiah pertama di tingkat sarjana. Suasana kampusnya tertib dan kondusif.',
                'name' => 'Nadia Kusuma',
                'meta' => 'Mahasiswa Semester 7 · Ekonomi Pembangunan',
                'initials' => 'NK',
                'accent' => 'gold',
            ],
        ];
    }

    private function formatDate(string $date, bool $short = false): string
    {
        $timestamp = strtotime($date);

        return date('j', $timestamp).' '.$this->monthName((int) date('n', $timestamp), $short).' '.date('Y', $timestamp);
    }

    private function monthName(int $month, bool $short = false): string
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $shortMonths = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        return $short ? $shortMonths[$month] : $months[$month];
    }
}
