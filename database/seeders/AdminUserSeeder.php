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

        if (is_string($password) && $password !== '') {
            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'BitacoraWeb Admin',
                    'password' => Hash::make($password),
                    'email_verified_at' => now(),
                ]
            );

            return;
        }

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => 'BitacoraWeb Admin',
                'password' => Hash::make(Str::password(32)),
                'email_verified_at' => now(),
            ]
        );
    }
}
