<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    private const VARIAN_NASI = [
        'label' => 'Varian Nasi',
        'choices' => [
            [
                'key' => 'putih',
                'label' => 'Nasi Putih (Standar)',
                'delta' => 0,
            ],
            [
                'key' => 'jeruk',
                'label' => 'Nasi Daun Jeruk',
                'delta' => 2000,
            ],
            [
                'key' => 'kuning',
                'label' => 'Nasi Kuning',
                'delta' => 4000,
            ],
        ],
    ];

    private const MENUS = [
        'Menu Harian' => [
            [
                'name' => 'Nasi Sambel Ayam',
                'description' => 'Nasi putih dengan sambel ayam khas.',
                'price' => 15000,
                'image' => 'image/segoayam.jpg',
            ],
            [
                'name' => 'Nasi Sambel Lele',
                'description' => 'Nasi putih dengan sambel lele goreng.',
                'price' => 12000,
                'image' => 'image/segolele.jpg',
            ],
            [
                'name' => 'Nasi Sambel Tahu Tempe',
                'description' => 'Nasi putih dengan sambel tahu dan tempe goreng.',
                'price' => 10000,
                'image' => 'image/segotahutempe.jpg',
            ],
            [
                'name' => 'Nasi Sambel Telor',
                'description' => 'Nasi putih dengan sambel telur goreng.',
                'price' => 11000,
                'image' => 'image/segotelor.jpg',
            ],
        ],

        'Paket Katering' => [
            [
                'name' => 'Nasi Kotak',
                'description' => 'Nasi kotak untuk pesanan katering.',
                'price' => 18000,
                'image' => 'image/kotpanggang.jpg',
            ],
            [
                'name' => 'Tumpeng',
                'description' => 'Tumpeng nasi kuning untuk acara.',
                'price' => 250000,
                'image' => 'image/10por.jpg',
            ],
        ],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $activeMenuIds = [];

            foreach (self::MENUS as $categoryName => $items) {
                $category = Category::firstOrCreate(
                    ['name' => $categoryName],
                    ['icon' => '🍽️']
                );

                foreach ($items as $item) {
                    $menu = Menu::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'name' => $item['name'],
                        ],
                        [
                            'description' => $item['description'],
                            'price' => $item['price'],
                            'image' => $item['image'],
                            'status_ketersediaan' => true,
                            'options' => self::VARIAN_NASI,
                        ]
                    );

                    $activeMenuIds[] = $menu->id;
                }
            }

            // Nonaktifkan menu lain tanpa menghapus riwayat pesanan.
            Menu::whereNotIn('id', $activeMenuIds)
                ->update(['status_ketersediaan' => false]);
        });
    }
}
