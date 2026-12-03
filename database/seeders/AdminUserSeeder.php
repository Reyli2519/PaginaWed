<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'bitacoraweb02@gmail.com');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            $password = app()->environment(['local', 'testing'])
                ? 'BitacoraAdmin2026!'
                : Str::password(24);
        }

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => 'BitacoraWeb Admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
