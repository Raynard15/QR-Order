<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Cafe;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $cafe = Cafe::first();

        $akun = [
            ['Owner Demo', 'owner@demo.testgit switch -c backup-tahap3', UserRole::Owner],
            ['Kasir Demo', 'kasir@demo.test', UserRole::Kasir],
            ['Dapur Demo', 'dapur@demo.test', UserRole::Dapur],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            User::create([
                'cafe_id' => $cafe->id,
                'name' => $nama,
                'email' => $email,
                'password' => bcrypt('password'),
                'role' => $role,
            ]);
        }
    }
}