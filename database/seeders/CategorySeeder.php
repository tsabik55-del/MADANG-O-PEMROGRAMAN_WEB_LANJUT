<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 'semua', 'name' => 'Semua Menu', 'icon' => '🍱'],
            ['id' => 'nasi_penyetan', 'name' => 'Nasi Penyetan', 'icon' => '🍛'],
            ['id' => 'nasi_kotak', 'name' => 'Nasi Kotak', 'icon' => '📦'],
            ['id' => 'tumpeng', 'name' => 'Tumpeng Mini', 'icon' => '🍚'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->updateOrInsert(['id' => $cat['id']], $cat);
        }
    }
}

