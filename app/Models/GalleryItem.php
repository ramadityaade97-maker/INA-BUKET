<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    public const VARIANTS = [
        'portrait' => 'Portrait (Tinggi)',
        'square' => 'Square (Persegi)',
        'landscape' => 'Landscape (Lebar)',
    ];

    protected $fillable = [
        'caption',
        'image',
        'alt',
        'variant',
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
