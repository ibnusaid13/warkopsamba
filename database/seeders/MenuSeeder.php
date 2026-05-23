<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::truncate();
        $menus = [
            // BIG MEALS
            ['nama_menu' => 'Katsu FF Vegetarian BBQ', 'kategori' => 'Big Meals', 'harga' => 23000, 'deskripsi' => 'Katsu, french fries, sauce bbq, vegetarian'],
            ['nama_menu' => 'Nasi Ronggeng Vegetarian', 'kategori' => 'Big Meals', 'harga' => 23000, 'deskripsi' => 'Nasi ronggeng khas samba with vegetarian'],
            ['nama_menu' => 'Nasi Kebakaran', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => '3 varian: cumi, tongkol, yamwir'],
            ['nama_menu' => 'Kwetiaw Ronggeng', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Spageti Carbonara', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Spageti Bolognese', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Spageti Bolognese + Katsu', 'kategori' => 'Big Meals', 'harga' => 20000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Mie', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Biasa', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Katsu Vegetarian', 'kategori' => 'Big Meals', 'harga' => 20000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Yamwir', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Rice Bowl Nugget Sambal Matah', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Rice Bowl Ayam Katsu Sambal Matah', 'kategori' => 'Big Meals', 'harga' => 18000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Katsu Vegetarian BBQ Pedas', 'kategori' => 'Big Meals', 'harga' => 23000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Katsu Vegetarian BBQ Ori', 'kategori' => 'Big Meals', 'harga' => 23000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Katsu Cabai Hijau Vegetarian', 'kategori' => 'Big Meals', 'harga' => 23000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Ati Ampela Cabe Hijau', 'kategori' => 'Big Meals', 'harga' => 18000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Ayam Cemara', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ayam Cebol', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Nasi Ronggeng Ayam Cebol', 'kategori' => 'Big Meals', 'harga' => 18000, 'deskripsi' => ''],
            ['nama_menu' => 'Naslor Bapack Pontianak', 'kategori' => 'Big Meals', 'harga' => 15000, 'deskripsi' => ''],

            // LIGHT MEALS
            ['nama_menu' => 'Indomie Ronggeng', 'kategori' => 'Light Meals', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Ronggeng + Telur', 'kategori' => 'Light Meals', 'harga' => 13000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Rebus', 'kategori' => 'Light Meals', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Rebus + Telur', 'kategori' => 'Light Meals', 'harga' => 13000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Nyemek', 'kategori' => 'Light Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Tek-Tek', 'kategori' => 'Light Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Indomie Dog-Dog', 'kategori' => 'Light Meals', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Katsu Mietek', 'kategori' => 'Light Meals', 'harga' => 18000, 'deskripsi' => ''],

            // ANEKA CEMILAN
            ['nama_menu' => 'Mix Platter S/J', 'kategori' => 'Aneka Cemilan', 'harga' => 15000, 'deskripsi' => 'French fries, Nugget, Sosis'],
            ['nama_menu' => 'Burger Samba', 'kategori' => 'Aneka Cemilan', 'harga' => 13000, 'deskripsi' => '2 varian: samba ayam & samba beef'],
            ['nama_menu' => 'Vamreng Cebol', 'kategori' => 'Aneka Cemilan', 'harga' => 15000, 'deskripsi' => 'Potongan ayam ronggeng mini renyah + saus BBQ'],
            ['nama_menu' => 'Kentang Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Otak-otak Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Dimsum', 'kategori' => 'Aneka Cemilan', 'harga' => 12000, 'deskripsi' => ''],
            ['nama_menu' => 'Mix Platter Small', 'kategori' => 'Aneka Cemilan', 'harga' => 15000, 'deskripsi' => 'Sosis, Kentang, Nugget'],
            ['nama_menu' => 'Mix Platter Jumbo', 'kategori' => 'Aneka Cemilan', 'harga' => 25000, 'deskripsi' => 'Sosis, Kentang, Nugget, Ayam Wings'],
            ['nama_menu' => 'Cheese Roll', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Tahu Ikan Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Otak Premium Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 12000, 'deskripsi' => ''],
            ['nama_menu' => 'Sosbak Big', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Fishroll Mix Dumpling Keju Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 15000, 'deskripsi' => ''],
            ['nama_menu' => 'Tahu Cabe Garam', 'kategori' => 'Aneka Cemilan', 'harga' => 12000, 'deskripsi' => ''],
            ['nama_menu' => 'Risol Mayo', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Cireng Rujak', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Maklor', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Kaki Naga', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Nugget Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Sosis Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Baso Tahu Ronggeng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Tempe Mendoan', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'Basreng', 'kategori' => 'Aneka Cemilan', 'harga' => 10000, 'deskripsi' => ''],
            ['nama_menu' => 'FF Cebol Vegetarian', 'kategori' => 'Aneka Cemilan', 'harga' => 12000, 'deskripsi' => ''],

            // SERIES KOPI
            ['nama_menu' => 'Kopi Hitam', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Kopi Nescafe', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Kopi Indocafe', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Kopi ABC', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Kopi Luwak White', 'kategori' => 'Series Kopi', 'harga' => 6000, 'deskripsi' => ''],
            ['nama_menu' => 'Good Day', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Torabika Kopi', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
            ['nama_menu' => 'Top Coffee', 'kategori' => 'Series Kopi', 'harga' => 5000, 'deskripsi' => ''],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}