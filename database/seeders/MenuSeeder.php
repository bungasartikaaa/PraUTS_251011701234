<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->insert([
            // KOPI BESTSELLER
            [
                'nama_menu' => 'Kopi Regal',
                'kategori' => 'Kopi Bestseller',
                'deskripsi' => 'Kopi susu dengan remahan biskuit Regal.',
                'harga' => 18000,
                'gambar' => 'kopi-regal.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Kopi Aren',
                'kategori' => 'Kopi Bestseller',
                'deskripsi' => 'Kopi susu dengan perpaduan gula aren.',
                'harga' => 16000,
                'gambar' => 'kopi-aren.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Kopi Almond',
                'kategori' => 'Kopi Bestseller',
                'deskripsi' => 'Kopi susu dengan rasa almond yang khas.',
                'harga' => 18000,
                'gambar' => 'kopi-almond.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // MAKANAN BERAT
            [
                'nama_menu' => 'Nasi Ayam Geprek',
                'kategori' => 'Makanan Berat',
                'deskripsi' => 'Nasi putih dengan ayam geprek dan sambal.',
                'harga' => 20000,
                'gambar' => 'ayam-geprek.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Nasi Ayam Bakar',
                'kategori' => 'Makanan Berat',
                'deskripsi' => 'Nasi putih dengan ayam bakar berbumbu.',
                'harga' => 22000,
                'gambar' => 'ayam-bakar.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Ricebowl Chicken Egg',
                'kategori' => 'Makanan Berat',
                'deskripsi' => 'Nasi dengan ayam dan telur.',
                'harga' => 20000,
                'gambar' => 'ricebowl-chicken-egg.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // SNACK
            [
                'nama_menu' => 'Banana Crispy',
                'kategori' => 'Snack',
                'deskripsi' => 'Pisang crispy dengan tekstur renyah.',
                'harga' => 15000,
                'gambar' => 'banana-crispy.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Mendoan',
                'kategori' => 'Snack',
                'deskripsi' => 'Tempe mendoan yang renyah dan gurih.',
                'harga' => 15000,
                'gambar' => 'mendoan.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'French Fries',
                'kategori' => 'Snack',
                'deskripsi' => 'Kentang goreng renyah untuk teman bersantai.',
                'harga' => 12000,
                'gambar' => 'french-fries.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // NON-COFFEE
            [
                'nama_menu' => 'Matcha',
                'kategori' => 'Non-Coffee',
                'deskripsi' => 'Minuman matcha dengan rasa teh hijau.',
                'harga' => 18000,
                'gambar' => 'matcha.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Choco',
                'kategori' => 'Non-Coffee',
                'deskripsi' => 'Minuman cokelat dengan rasa manis.',
                'harga' => 16000,
                'gambar' => 'choco.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Blue Curacao Squash',
                'kategori' => 'Non-Coffee',
                'deskripsi' => 'Minuman squash segar dengan warna biru.',
                'harga' => 16000,
                'gambar' => 'blue-curacao.jpg',
                'status_tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
