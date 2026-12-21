<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Limited Collab',
        'Automatic',
        'Chronograph',
        'Diver',
        'Dress Watch',
    ];

    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function getFotoUrlAttribute(): string
    {
        $foto = $this->foto ?: 'noimage.svg';

        if (! file_exists(public_path('storage/' . $foto)) && file_exists(public_path('images/' . $foto))) {
            return asset('images/' . $foto);
        }

        return asset('storage/' . $foto);
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
