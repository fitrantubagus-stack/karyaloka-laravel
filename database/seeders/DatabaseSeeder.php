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
                'nama' => 'KaryaLoka × Karasu Crimson Edition — 40mm',
                'kategori' => 'Limited Collab',
                'harga' => 4850000,
                'stok' => 4,
                'deskripsi' => 'Edisi kolaborasi bernomor seri 500 pcs dengan dial crimson sunburst bermotif bulu gagak, mesin otomatis Seiko NH35, casing baja tahan karat 316L, dan kaca safir anti-refleksi.',
                'foto' => 'watch-crimson-crow.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Suijin Emerald Wave — 200M',
                'kategori' => 'Diver',
                'harga' => 5490000,
                'stok' => 9,
                'deskripsi' => 'Jam tangan selam 200 meter terinspirasi elemen air anime klasik. Bezel keramik zamrud searah, indeks BGW9 Super-LumiNova, serta mesin otomatis Seiko NH36 dengan pengaman mahkota ulir.',
                'foto' => 'watch-emerald-wave.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Aegis Indigo Mecha — Chrono',
                'kategori' => 'Chronograph',
                'harga' => 6890000,
                'stok' => 3,
                'deskripsi' => 'Kronograf mekanikal-kuarsa presisi tinggi bertema kokpit mecha indigo. Dilengkapi sub-dial tachymeter berlapis, kaca safir cembung, casing 316L brushed, dan nomor ukiran kolektor di caseback.',
                'foto' => 'watch-indigo-mecha.jpg',
            ],
            [
                'nama' => 'KaryaLoka × Obsidian Shinobi — Stealth',
                'kategori' => 'Limited Collab',
                'harga' => 4290000,
                'stok' => 12,
                'deskripsi' => 'Kolaborasi edisi terbatas bertema shinobi malam dengan lapisan PVD hitam matte pada baja 316L, dial bertekstur kunai halus, kaca safir, dan mesin otomatis Jepang Miyota 9015 ultra-tipis.',
                'foto' => 'watch-obsidian-shinobi.jpg',
            ],
            [
                'nama' => 'KaryaLoka Akatsuki Guilloché — Automatic',
                'kategori' => 'Automatic',
                'harga' => 3650000,
                'stok' => 15,
                'deskripsi' => 'Jam tangan otomatis harian berdiameter 39mm dengan dial merah marun ukiran guilloché, rotor transparan berukir lambang KaryaLoka, mesin Miyota 8215, dan tali kulit sapi Italia.',
                'foto' => 'watch-crimson-crow.jpg',
            ],
            [
                'nama' => 'KaryaLoka Ryujin Jade — Dress Watch',
                'kategori' => 'Dress Watch',
                'harga' => 2450000,
                'stok' => 18,
                'deskripsi' => 'Siluet dress watch ramping 9,2mm dengan dial hijau zamrud satin, jarum dauphine berlapis emas 18K PVD, kaca safir tahan gores, dan ketahanan air 50 meter untuk acara formal.',
                'foto' => 'watch-emerald-wave.jpg',
            ],
            [
                'nama' => 'KaryaLoka Valkyrie Orbital — Automatic GMT',
                'kategori' => 'Automatic',
                'harga' => 5950000,
                'stok' => 6,
                'deskripsi' => 'Mesin otomatis Seiko NH34 GMT dua zona waktu dengan dial biru indigo metalik dan aksen neon mecha. Rantai baja 316L solid-link dengan gesper pengunci mikro.',
                'foto' => 'watch-indigo-mecha.jpg',
            ],
            [
                'nama' => 'KaryaLoka Kurogane Eclipse — Chronograph',
                'kategori' => 'Chronograph',
                'harga' => 3190000,
                'stok' => 11,
                'deskripsi' => 'Kronograf serba hitam bergaya taktis anime neo-Tokyo dengan tombol pusher bertekstur knurled, kaca safir berlapis AR, casing baja 316L, dan sertifikat keaslian bernomor.',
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
