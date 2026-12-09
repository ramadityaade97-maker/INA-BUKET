<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomSection extends Model
{
    public const LAYOUTS = [
        'split' => 'Split (Teks & Gambar)',
        'center' => 'Tengah Editorial',
        'banner' => 'Banner Sorotan / Promo',
    ];

    public const THEMES = [
        'cream' => 'Cream (Hangat)',
        'blush' => 'Blush Soft (Merah Muda Lembut)',
        'forest' => 'Forest Dark (Hijau Gelap Elegan)',
    ];

    public const POSITIONS = [
        'after_hero' => 'Setelah Hero',
        'after_about' => 'Setelah Tentang Kami',
        'after_products' => 'Setelah Katalog Produk',
        'after_gallery' => 'Setelah Galeri',
        'before_contact' => 'Sebelum Kontak',
    ];

    protected $fillable = [
        'eyebrow',
        'title',
        'accent',
        'body',
        'cta_label',
        'cta_url',
        'image',
        'layout',
        'theme',
        'position',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
