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
                'nama' => 'KaryaLoka × Kurama Kitsune Chakra — Chrono',
                'kategori' => 'Chronograph',
                'harga' => 3890000,
                'stok' => 14,
                'deskripsi' => 'Dial ilustrasi karakter rubah ekor sembilan dengan bezel hitam-oranye, kaca safir 9H, dan strap resin grafis tahan air 100M.',
                'foto' => 'watch-ninja-fox.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Tanjiro Hinokami Checkered — Diver',
                'kategori' => 'Diver',
                'harga' => 4250000,
                'stok' => 9,
                'deskripsi' => 'Ilustrasi karakter pendekar tebasan air-api pada dial penuh dengan strap motif kotak hijau-hitam khas haori dan mesin Seiko NH35.',
                'foto' => 'watch-tanjiro-blade.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Gear-5 Sun Pirate Cloud — Automatic',
                'kategori' => 'Automatic',
                'harga' => 4490000,
                'stok' => 4,
                'deskripsi' => 'Case champagne-gold brushed dengan ilustrasi kapten topi jerami di tengah awan petir putih dan strap grafis motif awan.',
                'foto' => 'watch-sun-pirate.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Gojo Mugen Six-Eyes — Titanium',
                'kategori' => 'Limited Collab',
                'harga' => 4650000,
                'stok' => 11,
                'deskripsi' => 'Case titanium grade-5 ringan dengan ilustrasi karakter penyihir mata biru kosmik dan jarum bercahaya Super-LumiNova cyan.',
                'foto' => 'watch-cosmic-sorcerer.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Kuromi Cheeky Charm — 36mm',
                'kategori' => 'Limited Collab',
                'harga' => 2790000,
                'stok' => 7,
                'deskripsi' => 'Kolaborasi Sanrio bertema Kuromi dengan ornamen karakter 3D metalik di bezel dan strap pastel berilustrasi penuh.',
                'foto' => 'watch-kuromi-charm.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Naruto Akatsuki Itachi — 40mm',
                'kategori' => 'Dress Watch',
                'harga' => 3950000,
                'stok' => 3,
                'deskripsi' => 'Rantai baja hitam matte 316L dengan dial merah siluet karakter Itachi & burung gagak Akatsuki bernomor seri 200 pcs.',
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
