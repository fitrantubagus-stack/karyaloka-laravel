<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@karyaloka.id'],
            [
                'name' => 'Operator KaryaLoka',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $samples = [
            [
                'nama' => 'KaryaLoka Field Parka — Olive Slate',
                'kategori' => 'Outerwear',
                'harga' => 649000,
                'stok' => 14,
                'deskripsi' => 'Jaket parka tahan angin berbahan ripstop ringan dengan 4 kantong utilitas dan jahitan seam-sealed untuk mobilitas harian.',
                'foto' => 'seed-parka.svg',
            ],
            [
                'nama' => 'KaryaLoka Transit Sling 4L — Charcoal',
                'kategori' => 'Tas & Carry',
                'harga' => 389000,
                'stok' => 22,
                'deskripsi' => 'Tas selempang ringkas 4 liter berbahan nilon daur ulang anti-cipratan dengan kompartemen cepat untuk ponsel dan dompet.',
                'foto' => 'seed-sling.svg',
            ],
            [
                'nama' => 'KaryaLoka Slim Card Wallet — Terracotta',
                'kategori' => 'Aksesori',
                'harga' => 219000,
                'stok' => 31,
                'deskripsi' => 'Dompet kartu tipis berbahan kulit nabati dengan pull-tab cepat untuk 6 kartu dan lipatan uang kertas.',
                'foto' => 'seed-wallet.svg',
            ],
            [
                'nama' => 'KaryaLoka Daily Tote 16L — Warm Sand',
                'kategori' => 'Tas & Carry',
                'harga' => 429000,
                'stok' => 9,
                'deskripsi' => 'Tote bag kanvas 14oz dengan sleeve laptop 14 inci berlapis busa dan tali webbing ergonomis.',
                'foto' => 'seed-tote.svg',
            ],
            [
                'nama' => 'KaryaLoka Heavyweight Hoodie — Ink Black',
                'kategori' => 'Essentials',
                'harga' => 479000,
                'stok' => 4,
                'deskripsi' => 'Hoodie katun fleece 420gsm potongan boxy rileks tanpa tali serut untuk siluet minimalis.',
                'foto' => 'seed-hoodie.svg',
            ],
            [
                'nama' => 'KaryaLoka Low-Top Runner — Bone',
                'kategori' => 'Footwear',
                'harga' => 789000,
                'stok' => 7,
                'deskripsi' => 'Sneaker harian bersol EVA responsif dengan upper suede dan mesh bernapas untuk jalan kaki seharian.',
                'foto' => 'seed-sneaker.svg',
            ],
            [
                'nama' => 'KaryaLoka 6-Panel Nylon Cap — Forest',
                'kategori' => 'Aksesori',
                'harga' => 159000,
                'stok' => 18,
                'deskripsi' => 'Topi 6-panel ringan cepat kering dengan pengatur belakang webbing dan visor melengkung lembut.',
                'foto' => 'seed-cap.svg',
            ],
            [
                'nama' => 'KaryaLoka Commuter Pack 22L — Matte Black',
                'kategori' => 'Tas & Carry',
                'harga' => 899000,
                'stok' => 3,
                'deskripsi' => 'Ransel kerja 22 liter dengan bukaan clamshell penuh, kompartemen laptop 16 inci, dan kantong botol tersembunyi.',
                'foto' => 'seed-backpack.svg',
            ],
            [
                'nama' => 'KaryaLoka Utility Vest — Stone Gray',
                'kategori' => 'Outerwear',
                'harga' => 529000,
                'stok' => 11,
                'deskripsi' => 'Rompi layering ringan berbahan taslan matte dengan ritsleting dua arah dan saku dada tersembunyi.',
                'foto' => 'seed-vest.svg',
            ],
        ];

        foreach ($samples as $item) {
            Product::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
