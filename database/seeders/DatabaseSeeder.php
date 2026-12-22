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
                'nama' => 'Naruto Shippuden × Kurama Chakra Mode — Chrono',
                'kategori' => 'Chronograph',
                'harga' => 3890000,
                'stok' => 14,
                'deskripsi' => 'Ilustrasi Kyuubi Kurama berpelindung dahi Konoha dengan pendaran Cakra oranye, kaca safir 9H, dan strap resin bermotif segel tahan air 100M.',
                'foto' => 'watch-ninja-fox.jpg',
            ],
            [
                'nama' => 'Demon Slayer: Tanjiro Hinokami & Mizu — Diver',
                'kategori' => 'Diver',
                'harga' => 4250000,
                'stok' => 9,
                'deskripsi' => 'Perpaduan Pernapasan Air & Hinokami Kagura dengan pedang Nichirin hitam, strap kotak hijau-hitam khas haori Tanjiro, dan mesin otomatis Seiko NH35.',
                'foto' => 'watch-tanjiro-blade.jpg',
            ],
            [
                'nama' => 'One Piece: Luffy Gear 5 Sun God Nika — Automatic',
                'kategori' => 'Automatic',
                'harga' => 4490000,
                'stok' => 4,
                'deskripsi' => 'Wujud Awakening Gear 5 bertopi jerami Mugiwara dengan selendang awan putih Hagoromo, petir Haki, dan case champagne-gold brushed.',
                'foto' => 'watch-sun-pirate.jpg',
            ],
            [
                'nama' => 'Jujutsu Kaisen: Satoru Gojo Six Eyes — Titanium',
                'kategori' => 'Limited Collab',
                'harga' => 4650000,
                'stok' => 11,
                'deskripsi' => 'Pendaran mata Rikugan di balik penutup mata dengan latar kosmik Domain Expansion: Unlimited Void (Muryokusho) dalam case titanium grade-5.',
                'foto' => 'watch-cosmic-sorcerer.jpg',
            ],
            [
                'nama' => 'My Hero Academia: U.A. Origin Trio — Plus Ultra',
                'kategori' => 'Chronograph',
                'harga' => 4350000,
                'stok' => 8,
                'deskripsi' => 'Tiga Quirk Kelas 1-A SMA U.A. dalam dial tri-sektor: One For All Midoriya, Explosion Bakugo, dan Half-Cold Half-Hot Todoroki.',
                'foto' => 'watch-mha-trio.jpg',
            ],
            [
                'nama' => 'Onegai My Melody × Sanrio: Kuromi & Baku — 36mm',
                'kategori' => 'Limited Collab',
                'harga' => 2790000,
                'stok' => 7,
                'deskripsi' => 'Kolaborasi resmi Kuromi dengan ornamen metalik 3D Baku di bezel atas, dial putih berilustrasi, dan strap pastel bertema surat.',
                'foto' => 'watch-kuromi-charm.jpg',
            ],
            [
                'nama' => 'Naruto Shippuden: Itachi Uchiha Tsukuyomi — 40mm',
                'kategori' => 'Dress Watch',
                'harga' => 3950000,
                'stok' => 3,
                'deskripsi' => 'Dial merah Tsukuyomi dengan siluet Itachi Uchiha, kawanan gagak genjutsu, dan jubah Akatsuki di atas rantai baja hitam matte 316L.',
                'foto' => 'watch-obsidian-shinobi.jpg',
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
