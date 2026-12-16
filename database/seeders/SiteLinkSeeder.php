<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['group_name' => 'sistem-informasi', 'label' => 'SIAKAD Mahasiswa', 'url' => '#', 'is_external' => true],
            ['group_name' => 'sistem-informasi', 'label' => 'E-Learning Lentera', 'url' => '#', 'is_external' => true],
            ['group_name' => 'sistem-informasi', 'label' => 'Perpustakaan Digital', 'url' => '#', 'is_external' => true],
            ['group_name' => 'sistem-informasi', 'label' => 'Repository Riset', 'url' => '#', 'is_external' => true],
            ['group_name' => 'sistem-informasi', 'label' => 'Portal Dosen & Tendik', 'url' => '#', 'is_external' => true],
            ['group_name' => 'sistem-informasi', 'label' => 'Tracer Study Alumni', 'url' => '#', 'is_external' => true],
            ['group_name' => 'layanan-administrasi', 'label' => 'Pusat Berita & Siaran Pers', 'url' => '/berita', 'is_external' => false],
            ['group_name' => 'layanan-administrasi', 'label' => 'Direktori Fakultas & Prodi', 'url' => '/program-studi', 'is_external' => false],
            ['group_name' => 'layanan-administrasi', 'label' => 'Informasi Fasilitas Kampus', 'url' => '/fasilitas', 'is_external' => false],
            ['group_name' => 'layanan-administrasi', 'label' => 'Panel Admin Portal', 'url' => '/admin', 'is_external' => false],
        ];

        foreach ($links as $index => $link) {
            SiteLink::query()->updateOrCreate(
                [
                    'group_name' => $link['group_name'],
                    'label' => $link['label'],
                ],
                array_merge($link, [
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ])
            );
        }
    }
}
