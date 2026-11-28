<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Table;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        $cafe = Cafe::create([
            'nama' => 'Kafe Demo',
            'slug' => 'kafe-demo',
            'alamat' => 'Cikarang, Bekasi',
            'pajak_persen' => 10,
            'service_persen' => 0,
        ]);

        foreach (range(1, 5) as $no) {
            Table::create([
                'cafe_id' => $cafe->id,
                'nomor_meja' => (string) $no,
                'qr_token' => Str::random(32),
            ]);
        }
    }
}