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
                'nama' => 'KaryaLoka × Naruto Akatsuki Itachi Edition — 40mm',
                'kategori' => 'Limited Collab',
                'harga' => 4890000,
                'stok' => 4,
                'deskripsi' => 'Edisi kolaborasi Naruto Shippuden bernomor seri 500 pcs dengan dial obsidian motif awan Akatsuki & siluet Itachi, casing PVD baja 316L, kaca safir AR, dan mesin otomatis Miyota 9015.',
                'foto' => 'watch-obsidian-shinobi.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Kuromi Cheeky Charm Edition — 36mm',
                'kategori' => 'Limited Collab',
                'harga' => 3290000,
                'stok' => 7,
                'deskripsi' => 'Kolaborasi resmi Sanrio × KaryaLoka bertema Kuromi dengan dial ungu-hitam ikonik, detail charm tengkorak pink pada jarum detik, casing baja 316L poles cermin, dan kaca safir.',
                'foto' => 'watch-kuromi-charm.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Karasu Crimson Sharingan — 40mm',
                'kategori' => 'Limited Collab',
                'harga' => 4850000,
                'stok' => 5,
                'deskripsi' => 'Edisi terbatas 500 pcs dengan dial crimson sunburst bermotif gagak dan aksen tomoe halus, mesin otomatis Seiko NH35, casing baja tahan karat 316L, dan kaca safir anti-refleksi.',
                'foto' => 'watch-crimson-crow.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Demon Slayer Emerald Hashira — Diver 200M',
                'kategori' => 'Diver',
                'harga' => 5490000,
                'stok' => 9,
                'deskripsi' => 'Jam tangan selam 200 meter terinspirasi pola haori zamrud Hashira. Bezel keramik hijau searah, indeks BGW9 Super-LumiNova, serta mesin otomatis Seiko NH36 dengan mahkota ulir.',
                'foto' => 'watch-emerald-wave.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Eva Unit-01 Indigo Mecha — Chrono',
                'kategori' => 'Chronograph',
                'harga' => 6890000,
                'stok' => 3,
                'deskripsi' => 'Kronograf mekanikal-kuarsa presisi tinggi bertema kokpit mecha Unit-01 indigo. Sub-dial tachymeter berlapis, kaca safir cembung, casing 316L brushed, dan ukiran nomor kolektor.',
                'foto' => 'watch-indigo-mecha.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Kurama Ninja Fox Nine-Tails — Automatic',
                'kategori' => 'Automatic',
                'harga' => 4250000,
                'stok' => 14,
                'deskripsi' => 'Edisi kolaborasi shinobi bertema rubah berekor sembilan dengan dial oranye-hitam aksen cakra emas, casing baja 316L brushed 40mm, kaca safir AR, dan mesin otomatis Miyota 8215.',
                'foto' => 'watch-ninja-fox.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Gojo Cosmic Sorcerer Infinity — Dress Watch',
                'kategori' => 'Dress Watch',
                'harga' => 4650000,
                'stok' => 11,
                'deskripsi' => 'Dress watch edisi kolaborasi penyihir kosmik 38mm dengan dial nebula biru-ungu berkilau, indeks baton perak, kaca safir tahan gores, dan ketahanan air 50 meter.',
                'foto' => 'watch-cosmic-sorcerer.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Akira Neo-Tokyo Orbital — Automatic GMT',
                'kategori' => 'Automatic',
                'harga' => 5950000,
                'stok' => 6,
                'deskripsi' => 'Mesin otomatis Seiko NH34 GMT dua zona waktu dengan dial biru indigo metalik dan aksen neon mecha anime cyberpunk Neo-Tokyo. Rantai baja 316L solid-link dengan gesper pengunci mikro.',
                'foto' => 'watch-indigo-mecha.jpg',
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
