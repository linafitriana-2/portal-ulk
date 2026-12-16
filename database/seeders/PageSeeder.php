<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'profil',
                'title' => 'Profil Universitas Lentera Khatulistiwa',
                'subtitle' => 'Identitas Institusi',
                'meta_description' => 'Profil, identitas institusi, visi, dan misi Universitas Lentera Khatulistiwa.',
                'image' => 'images/hero-campus-community.svg',
                'content' => [
                    'paragraphs' => [
                        'Universitas Lentera Khatulistiwa adalah perguruan tinggi yang berkomitmen menghadirkan pendidikan bermutu, riset yang bermanfaat, dan pengabdian masyarakat yang berkelanjutan. Seluruh proses pembelajaran diarahkan untuk membentuk lulusan yang kompeten, berkarakter, dan siap berkontribusi di tingkat daerah maupun nasional.',
                        'Berlokasi di Pontianak, Kalimantan Barat, kampus ini mengembangkan pembelajaran yang memadukan penguatan keilmuan, pemanfaatan teknologi, serta kedekatan dengan kebutuhan masyarakat dan lingkungan sekitar.',
                    ],
                    'facts' => [
                        ['label' => 'Akreditasi Institusi', 'value' => 'Unggul'],
                        ['label' => 'Fakultas', 'value' => '4 Fakultas'],
                        ['label' => 'Program Studi', 'value' => '17 Program Studi'],
                        ['label' => 'Lokasi Kampus', 'value' => 'Pontianak, Kalimantan Barat'],
                    ],
                    'stats' => [
                        ['value' => '18.450', 'label' => 'Mahasiswa Aktif'],
                        ['value' => '17', 'label' => 'Program Studi'],
                        ['value' => '620+', 'label' => 'Dosen & Peneliti'],
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'sambutan-pimpinan',
                'title' => 'Menjaga Tradisi Keilmuan, Menjawab Tantangan Zaman',
                'subtitle' => 'Sambutan Pimpinan',
                'meta_description' => 'Sambutan Rektor Universitas Lentera Khatulistiwa.',
                'image' => 'images/rector-portrait.svg',
                'content' => [
                    'greeting_title' => 'Menjaga Tradisi Keilmuan, Menjawab Tantangan Zaman',
                    'name' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                    'role' => 'Rektor Universitas Lentera Khatulistiwa',
                    'quote' => 'Selamat datang di portal resmi Universitas Lentera Khatulistiwa. Kami berkomitmen menyediakan ekosistem pendidikan tinggi yang inklusif, riset yang berdampak langsung bagi masyarakat, serta tata kelola kampus yang transparan dan akuntabel.',
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'visi-misi',
                'title' => 'Visi & Misi',
                'subtitle' => 'Arah Institusi',
                'meta_description' => 'Visi dan misi Universitas Lentera Khatulistiwa.',
                'image' => null,
                'content' => [
                    'vision' => 'Menjadi universitas unggul yang berkarakter, berdaya saing global, dan berkontribusi nyata bagi pembangunan berkelanjutan di kawasan Khatulistiwa.',
                    'missions' => [
                        'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan relevan dengan kebutuhan zaman.',
                        'Mengembangkan riset dan inovasi yang berdampak bagi masyarakat, industri, dan pelestarian lingkungan.',
                        'Memperkuat pengabdian kepada masyarakat melalui kolaborasi lintas sektor dan kearifan lokal.',
                        'Membangun tata kelola kampus yang transparan, akuntabel, dan berorientasi pada pelayanan.',
                    ],
                ],
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
