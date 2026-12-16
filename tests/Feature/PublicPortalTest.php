<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('portal.admin.email', 'admin@example.test');
        config()->set('portal.admin.password', 'Rahasia123!');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_return_successful_responses(): void
    {
        $pages = [
            route('public.home') => 'Membangun Generasi Cendekia dari Jantung Khatulistiwa',
            route('public.profile') => 'Visi & Misi',
            route('public.study-programs') => 'Teknik & Sains',
            route('public.facilities') => 'Fasilitas Kampus Modern',
            route('public.news.index') => 'Pusat Berita Kampus',
            route('public.events.index') => 'Agenda Kegiatan Kampus',
        ];

        foreach ($pages as $url => $expectedText) {
            $this->get($url)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_home_displays_news_announcements_and_active_events_only(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Berita Terkini')
            ->assertSee('Pengumuman')
            ->assertSee('Simposium Nasional Transformasi Digital Pendidikan Tinggi')
            ->assertDontSee('Rapat Koordinasi Pengelolaan Beasiswa Internal');
    }

    public function test_news_detail_can_be_opened_by_slug(): void
    {
        $this->get(route('public.news.show', 'wisuda-angkatan-xxiv-kukuhkan-1420-lulusan-unggul'))
            ->assertOk()
            ->assertSee('Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul')
            ->assertSee('Biro Humas & Protokoler')
            ->assertSee('Kembali ke Daftar Berita');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get('/berita/slug-berita-yang-tidak-ada')->assertNotFound();
    }

    public function test_news_search_filters_results(): void
    {
        $this->get(route('public.news.index', ['q' => 'Robotika']))
            ->assertOk()
            ->assertSee('Tim Robotika Khatulistiwa Raih Juara Kontes Nasional')
            ->assertDontSee('Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul');
    }

    public function test_news_search_is_case_insensitive(): void
    {
        $this->get(route('public.news.index', ['q' => 'ROBOTIKA']))
            ->assertOk()
            ->assertSee('Tim Robotika Khatulistiwa Raih Juara Kontes Nasional')
            ->assertDontSee('Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul');
    }

    public function test_news_category_filter_filters_results(): void
    {
        $this->get(route('public.news.index', ['kategori' => 'Riset']))
            ->assertOk()
            ->assertSee('Peresmian Laboratorium Energi Surya Terpadu Kalimantan')
            ->assertDontSee('Wisuda Angkatan XXIV Kukuhkan 1.420 Lulusan Unggul');
    }

    public function test_news_list_is_paginated_and_keeps_search_query(): void
    {
        $this->get(route('public.news.index', ['q' => 'a', 'page' => 2]))
            ->assertOk()
            ->assertSee('Halaman 2');

        $this->get(route('public.news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Mahasiswa Ilmu Komunikasi Raih Penghargaan Kampanye Publik');
    }

    public function test_agenda_list_only_displays_active_events(): void
    {
        $this->get(route('public.events.index'))
            ->assertOk()
            ->assertSee('Simposium Nasional Transformasi Digital Pendidikan Tinggi')
            ->assertSee('Expo Inovasi Mahasiswa & Pameran Tugas Akhir')
            ->assertDontSee('Rapat Koordinasi Pengelolaan Beasiswa Internal');
    }

    public function test_event_detail_can_be_opened_by_slug(): void
    {
        $this->get(route('public.events.show', 'simposium-nasional-transformasi-digital-pendidikan-tinggi'))
            ->assertOk()
            ->assertSee('Simposium Nasional Transformasi Digital Pendidikan Tinggi')
            ->assertSee('Auditorium Utama Khatulistiwa')
            ->assertSee('Fakultas Teknik & Sains')
            ->assertSee('Kembali ke Daftar Agenda');
    }

    public function test_inactive_or_unknown_event_slug_returns_not_found(): void
    {
        $this->get('/agenda/rapat-koordinasi-pengelolaan-beasiswa-internal')->assertNotFound();
        $this->get('/agenda/slug-agenda-yang-tidak-ada')->assertNotFound();
    }
}
