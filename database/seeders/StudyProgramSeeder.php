<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $clusters = [
            [
                'faculty' => 'Teknik & Sains',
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
                'faculty' => 'Ekonomi & Bisnis',
                'summary' => 'Pendidikan ekonomi, manajemen, dan bisnis digital dengan penekanan pada keberlanjutan dan praktik industri.',
                'programs' => [
                    ['name' => 'Manajemen', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Akuntansi', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Ekonomi Pembangunan', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Bisnis Digital', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
            [
                'faculty' => 'Hukum & Sosial',
                'summary' => 'Kajian hukum, kebijakan publik, komunikasi, dan hubungan internasional untuk tata kelola masyarakat yang adil.',
                'programs' => [
                    ['name' => 'Ilmu Hukum', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Administrasi Publik', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Ilmu Komunikasi', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Hubungan Internasional', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
            [
                'faculty' => 'Ilmu Kesehatan',
                'summary' => 'Pendidikan kesehatan yang berorientasi pada pelayanan primer, riset klinis, dan kesehatan masyarakat.',
                'programs' => [
                    ['name' => 'Kedokteran', 'degree' => 'S1', 'accreditation' => 'Baik Sekali'],
                    ['name' => 'Farmasi Klinis', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Ilmu Keperawatan', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                    ['name' => 'Kesehatan Masyarakat', 'degree' => 'S1', 'accreditation' => 'Unggul'],
                ],
            ],
        ];

        $sortOrder = 1;

        foreach ($clusters as $cluster) {
            foreach ($cluster['programs'] as $program) {
                StudyProgram::query()->updateOrCreate(
                    ['slug' => Str::slug($program['name'])],
                    [
                        'name' => $program['name'],
                        'faculty' => $cluster['faculty'],
                        'degree' => $program['degree'],
                        'accreditation' => $program['accreditation'],
                        'description' => $cluster['summary'],
                        'is_active' => true,
                        'sort_order' => $sortOrder++,
                    ]
                );
            }
        }
    }
}
