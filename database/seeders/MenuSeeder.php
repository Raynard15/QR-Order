<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $cafe = Cafe::first();

        $data = [
            'Kopi' => [
                ['Kopi Susu', 'Espresso dengan susu dan gula aren', 18000],
                ['Americano', 'Espresso dengan air panas', 15000],
                ['Cappuccino', 'Espresso dengan susu berbusa', 22000],
            ],
            'Non-Kopi' => [
                ['Teh Lemon', 'Teh dingin dengan perasan lemon', 12000],
                ['Coklat Dingin', 'Coklat susu dengan es', 20000],
            ],
            'Makanan' => [
                ['Nasi Goreng', 'Nasi goreng telur dan ayam suwir', 25000],
                ['Kentang Goreng', 'Kentang goreng dengan saus', 17000],
                ['Roti Bakar', 'Roti bakar coklat keju', 16000],
            ],
        ];

        $urutan = 1;
        foreach ($data as $namaKategori => $menus) {
            $kategori = Category::create([
                'cafe_id' => $cafe->id,
                'nama' => $namaKategori,
                'urutan' => $urutan++,
            ]);

            foreach ($menus as [$nama, $deskripsi, $harga]) {
                Menu::create([
                    'cafe_id' => $cafe->id,
                    'category_id' => $kategori->id,
                    'nama' => $nama,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                ]);
            }
        }
    }
}