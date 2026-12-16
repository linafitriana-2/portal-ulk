<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            $this->command?->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di .env; akun admin awal dilewati.');

            return;
        }

        $email = Str::lower(trim($email));

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator Portal',
                'role' => User::ROLE_ADMIN,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
    }
}
