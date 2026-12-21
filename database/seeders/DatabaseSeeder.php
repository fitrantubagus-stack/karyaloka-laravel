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
                'nama' => 'KaryaLoka × Akatsuki Guilloché — Automatic',
                'kategori' => 'Automatic',
                'harga' => 3650000,
                'stok' => 15,
                'deskripsi' => 'Jam tangan otomatis harian 39mm dengan dial merah marun ukiran guilloché terinspirasi jubah Akatsuki, rotor transparan berukir lambang KaryaLoka, mesin Miyota 8215, dan tali kulit Italia.',
                'foto' => 'watch-crimson-crow.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Suijin Jade Wave — Dress Watch',
                'kategori' => 'Dress Watch',
                'harga' => 2450000,
                'stok' => 18,
                'deskripsi' => 'Siluet dress watch ramping 9,2mm dengan dial hijau zamrud satin ala teknik pernapasan air, jarum dauphine berlapis emas 18K PVD, kaca safir tahan gores, dan ketahanan air 50 meter.',
                'foto' => 'watch-emerald-wave.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Neo-Tokyo Orbital — Automatic GMT',
                'kategori' => 'Automatic',
                'harga' => 5950000,
                'stok' => 6,
                'deskripsi' => 'Mesin otomatis Seiko NH34 GMT dua zona waktu dengan dial biru indigo metalik dan aksen neon mecha anime klasik. Rantai baja 316L solid-link dengan gesper pengunci mikro.',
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
