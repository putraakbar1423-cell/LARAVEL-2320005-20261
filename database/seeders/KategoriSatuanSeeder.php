<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Kategori
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Elektronik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Pakaian', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Makanan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Minuman', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Peralatan Rumah Tangga', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Seed Satuan
        DB::table('satuan')->insert([
            ['nama_satuan' => 'Pcs', 'created_at' => now(), 'updated_at' => now()],
            ['nama_satuan' => 'Kg', 'created_at' => now(), 'updated_at' => now()],
            ['nama_satuan' => 'Liter', 'created_at' => now(), 'updated_at' => now()],
            ['nama_satuan' => 'Box', 'created_at' => now(), 'updated_at' => now()],
            ['nama_satuan' => 'Lusin', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
