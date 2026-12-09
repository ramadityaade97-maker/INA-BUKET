<?php

namespace App\Services;

use App\Models\CustomSection;
use App\Models\FaqItem;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SiteContentService
{
    private ?array $cachedSettings = null;

    public const DEFAULT_THEME = [
        'theme_cream' => '#fbf7f2',
        'theme_ivory' => '#fffdf9',
        'theme_blush' => '#f2dfde',
        'theme_blush_soft' => '#f8efed',
        'theme_rose' => '#b76e79',
        'theme_rose_deep' => '#92505c',
        'theme_forest' => '#2d3a32',
        'theme_gold' => '#c6a15b',
    ];

    public const DEFAULT_QUICK_NOTES = [
        'Nuansa pastel & putih',
        'Nuansa dusty pink',
        'Wrapping Korean style',
        'Pita satin elegan',
        'Tambahkan kartu ucapan',
        'Aksen mutiara & kupu-kupu',
    ];

    public const FEATURE_KEYS = [
        'show_promo_banner' => [
            'label' => 'Banner Promo / Pengumuman Atas',
            'description' => 'Tampilkan pita info promo atau pengumuman singkat di bagian paling atas website.',
            'default' => false,
        ],
        'show_about' => [
            'label' => 'Section Tentang Kami',
            'description' => 'Cerita brand, foto atelier, dan keunggulan singkat di beranda.',
            'default' => true,
        ],
        'show_products' => [
            'label' => 'Section Katalog Produk',
            'description' => 'Tampilkan daftar koleksi buket lengkap dengan filter kategori & detail modal.',
            'default' => true,
        ],
        'show_why' => [
            'label' => 'Section Keunggulan (Why Us)',
            'description' => 'Blok gelap elegan berisi 5 alasan memilih Ina Buket.',
            'default' => true,
        ],
        'show_gallery' => [
            'label' => 'Section Galeri Foto',
            'description' => 'Grid masonry karya buket dengan fitur lightbox zoom.',
            'default' => true,
        ],
        'show_order_steps' => [
            'label' => 'Section Cara Pesan',
            'description' => 'Alur 5 langkah pemesanan dan ajakan ke form pesanan.',
            'default' => true,
        ],
        'show_testimonials' => [
            'label' => 'Section Testimoni',
            'description' => 'Kartu ulasan pelanggan di beranda.',
            'default' => true,
        ],
        'show_faq' => [
            'label' => 'Section FAQ Interaktif (Accordion)',
            'description' => 'Tampilkan daftar pertanyaan yang sering diajukan sebelum bagian Kontak.',
            'default' => true,
        ],
        'show_contact' => [
            'label' => 'Section Kontak & Peta',
            'description' => 'Panel kontak WhatsApp, Instagram, alamat, dan kartu peta Sesetan.',
            'default' => true,
        ],
        'show_floating_whatsapp' => [
            'label' => 'Tombol WhatsApp Melayang',
            'description' => 'Tombol chat hijau di pojok kanan bawah di semua halaman publik.',
            'default' => true,
        ],
    ];

    public function defaults(): array
    {
        $brand = config('inabuket.brand', []);

        return [
            'brand_name' => $brand['name'] ?? 'INA BUKET',
            'brand_subtitle' => $brand['subtitle'] ?? 'Flower Atelier Bali',
            'brand_tagline' => $brand['tagline'] ?? 'Beautiful Bouquets, Made with Love.',
            'brand_description' => $brand['description'] ?? 'Ina Buket hadir untuk membantu kamu menyampaikan perasaan melalui rangkaian buket yang dibuat dengan penuh perhatian, kreativitas, dan cinta.',
            'location' => $brand['location'] ?? 'Sesetan, Denpasar Selatan, Bali',
            'instagram' => $brand['instagram'] ?? '@inabuketbali',
            'instagram_url' => $brand['instagram_url'] ?? 'https://www.instagram.com/inabuketbali/',
            'maps_url' => $brand['maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=Sesetan%2C%20Denpasar%20Selatan%2C%20Bali',
            'whatsapp' => (string) config('inabuket.whatsapp', '6281234567890'),
            'whatsapp_message' => (string) config('inabuket.whatsapp_message', 'Halo Ina Buket, saya ingin bertanya tentang buket.'),
            'logo_image' => '',

            'hero_eyebrow' => 'Handcrafted flower atelier Bali',
            'hero_title' => 'Beautiful',
            'hero_title_accent' => 'Bouquets',
            'hero_title_line2' => 'Made with Love.',
            'hero_description' => 'Temukan buket spesial untuk setiap momen berharga bersama Ina Buket.',
            'hero_image' => 'hero-bouquet.jpg',
            'hero_note' => 'Setiap buket dirangkai dengan perhatian pada detail.',

            'about_eyebrow' => 'Tentang Kami',
            'about_title' => 'More Than Just',
            'about_title_accent' => 'a Bouquet',
            'about_description' => $brand['description'] ?? '',
            'about_body_1' => 'Setiap buket dirangkai dengan pendekatan personal. Warna, bunga, dan detail disesuaikan dengan cerita di balik hadiahnya. Bukan sekadar produk, tetapi cara untuk membuat seseorang merasa diperhatikan.',
            'about_body_2' => 'Berbasis di Sesetan, Denpasar Selatan, Ina Buket melayani pemesanan buket custom untuk ulang tahun, wisuda, anniversary, atau sekadar kejutan kecil di hari biasa.',
            'about_image_main' => 'about-atelier.jpg',
            'about_image_inset' => 'product-gift.jpg',

            'promo_badge' => 'Promo Spesial',
            'promo_text' => 'Gratis kartu ucapan custom untuk setiap pemesanan buket minggu ini.',
            'promo_cta_label' => 'Pesan Sekarang',
            'promo_cta_url' => '/pesan',

            'order_eyebrow' => 'Form Pemesanan',
            'order_heading' => 'Ceritakan',
            'order_heading_accent' => 'Buket Impianmu',
            'order_lead' => 'Pilih rangkaian favoritmu, ceritakan nuansa warna dan detail yang diinginkan, lalu lanjutkan ke WhatsApp agar admin dapat mengonfirmasi ketersediaan, harga final, dan jadwal pengerjaannya.',
            'order_budgets' => config('inabuket.order_budgets', []),
            'order_quick_notes' => self::DEFAULT_QUICK_NOTES,

            ...self::DEFAULT_THEME,
            ...collect(self::FEATURE_KEYS)->map(fn (array $meta) => $meta['default'])->all(),
        ];
    }

    public function canUseDatabase(): bool
    {
        if (config('inabuket.static_export')) {
            return false;
        }

        try {
            return Schema::hasTable('site_settings');
        } catch (Throwable) {
            return false;
        }
    }

    public function settings(): array
    {
        if ($this->cachedSettings !== null) {
            return $this->cachedSettings;
        }

        $merged = $this->defaults();

        if ($this->canUseDatabase()) {
            try {
                $rows = SiteSetting::query()->pluck('value', 'key')->all();

                foreach ($rows as $key => $rawValue) {
                    if ($key === 'order_budgets' || $key === 'order_quick_notes') {
                        $decoded = json_decode((string) $rawValue, true);
                        if (is_array($decoded) && $decoded !== []) {
                            $merged[$key] = array_values($decoded);
                        }
                        continue;
                    }

                    if (array_key_exists($key, self::FEATURE_KEYS)) {
                        $merged[$key] = filter_var($rawValue, FILTER_VALIDATE_BOOLEAN);
                        continue;
                    }

                    if ($rawValue !== null) {
                        $merged[$key] = $rawValue;
                    }
                }
            } catch (Throwable) {
                // Tetap gunakan default dari config bila DB belum siap.
            }
        }

        return $this->cachedSettings = $merged;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->settings();

        return $all[$key] ?? $default;
    }

    public function putMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            $stored = is_array($value)
                ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE)
                : (is_bool($value) ? ($value ? '1' : '0') : ($value === null ? '' : (string) $value));

            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $stored]
            );
        }

        $this->cachedSettings = null;
    }

    public function brand(): array
    {
        $s = $this->settings();

        return [
            'name' => $s['brand_name'],
            'subtitle' => $s['brand_subtitle'],
            'tagline' => $s['brand_tagline'],
            'description' => $s['brand_description'],
            'location' => $s['location'],
            'instagram' => $s['instagram'],
            'instagram_url' => $s['instagram_url'],
            'maps_url' => $s['maps_url'],
            'logo_url' => $s['logo_image'] ? $this->resolveImageUrl($s['logo_image']) : null,
        ];
    }

    public function whatsappNumber(): string
    {
        return preg_replace('/\D+/', '', (string) $this->get('whatsapp', config('inabuket.whatsapp'))) ?: '6281234567890';
    }

    public function whatsappBaseUrl(): string
    {
        return 'https://wa.me/'.$this->whatsappNumber().'?text=';
    }

    public function defaultWhatsappUrl(): string
    {
        return $this->whatsappBaseUrl().rawurlencode((string) $this->get('whatsapp_message'));
    }

    public function themeOverridesCss(): string
    {
        $s = $this->settings();
        $map = [
            'theme_cream' => '--color-cream',
            'theme_ivory' => '--color-ivory',
            'theme_blush' => '--color-blush',
            'theme_blush_soft' => '--color-blush-soft',
            'theme_rose' => '--color-rose',
            'theme_rose_deep' => '--color-rose-deep',
            'theme_forest' => '--color-forest',
            'theme_gold' => '--color-gold',
        ];

        $declarations = [];
        foreach ($map as $key => $cssVar) {
            $val = trim((string) ($s[$key] ?? ''));
            $default = self::DEFAULT_THEME[$key];

            if ($val !== '' && strtolower($val) !== strtolower($default) && preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
                $declarations[] = "{$cssVar}: {$val};";
            }
        }

        if ($declarations === []) {
            return '';
        }

        return ':root { '.implode(' ', $declarations).' }';
    }

    public function products(bool $onlyActive = true): Collection
    {
        if ($this->canUseDatabase() && Schema::hasTable('products')) {
            try {
                $query = Product::query()->orderBy('sort_order')->orderBy('id');
                if ($onlyActive) {
                    $query->where('is_active', true);
                }
                $rows = $query->get();

                if ($rows->isNotEmpty() || ! $onlyActive) {
                    return $rows->map(fn (Product $product): array => $this->formatProductArray([
                        'id' => $product->id,
                        'slug' => $product->slug,
                        'name' => $product->name,
                        'category' => $product->category,
                        'category_label' => $product->category_label,
                        'description' => $product->description,
                        'long_description' => $product->long_description ?: $product->description,
                        'price' => $product->price,
                        'image' => $product->image,
                        'alt' => $product->alt ?: $product->name,
                        'is_active' => $product->is_active,
                        'sort_order' => $product->sort_order,
                    ]));
                }
            } catch (Throwable) {
                // fallback ke config
            }
        }

        return collect(config('inabuket.products', []))
            ->map(fn (array $product): array => $this->formatProductArray($product));
    }

    public function categories(): array
    {
        $products = $this->products(true);
        $categories = ['all' => 'Semua'];

        foreach ($products as $product) {
            $slug = (string) ($product['category'] ?? '');
            $label = (string) ($product['category_label'] ?? $product['name'] ?? '');
            if ($slug !== '' && ! array_key_exists($slug, $categories)) {
                $categories[$slug] = $label;
            }
        }

        return $categories;
    }

    public function gallery(bool $onlyActive = true): Collection
    {
        if ($this->canUseDatabase() && Schema::hasTable('gallery_items')) {
            try {
                $query = GalleryItem::query()->orderBy('sort_order')->orderBy('id');
                if ($onlyActive) {
                    $query->where('is_active', true);
                }
                $rows = $query->get();

                if ($rows->isNotEmpty() || ! $onlyActive) {
                    return $rows->map(fn (GalleryItem $item): array => [
                        'id' => $item->id,
                        'caption' => $item->caption,
                        'image' => $item->image,
                        'image_url' => $this->resolveImageUrl($item->image),
                        'alt' => $item->alt ?: $item->caption,
                        'variant' => $item->variant ?: 'square',
                        'is_active' => $item->is_active,
                        'sort_order' => $item->sort_order,
                    ]);
                }
            } catch (Throwable) {
                // fallback
            }
        }

        return collect(config('inabuket.gallery', []))->map(fn (array $item): array => [
            ...$item,
            'image_url' => $this->resolveImageUrl($item['image'] ?? ''),
        ]);
    }

    public function testimonials(bool $onlyActive = true): Collection
    {
        if ($this->canUseDatabase() && Schema::hasTable('testimonials')) {
            try {
                $query = Testimonial::query()->orderBy('sort_order')->orderBy('id');
                if ($onlyActive) {
                    $query->where('is_active', true);
                }
                $rows = $query->get();

                if ($rows->isNotEmpty() || ! $onlyActive) {
                    return $rows->map(fn (Testimonial $item): array => [
                        'id' => $item->id,
                        'quote' => $item->quote,
                        'name' => $item->name,
                        'meta' => $item->meta ?: '',
                        'featured' => $item->is_featured,
                        'placeholder' => $item->is_placeholder,
                        'is_active' => $item->is_active,
                        'sort_order' => $item->sort_order,
                    ]);
                }
            } catch (Throwable) {
                // fallback
            }
        }

        return collect(config('inabuket.testimonials', []))->values()->map(fn (array $item, int $idx): array => [
            ...$item,
            'featured' => $idx === 1,
        ]);
    }

    public function customSectionsByPosition(): Collection
    {
        if (! $this->canUseDatabase() || ! Schema::hasTable('custom_sections')) {
            return collect();
        }

        try {
            return CustomSection::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(function (CustomSection $section): array {
                    return [
                        'id' => $section->id,
                        'eyebrow' => $section->eyebrow,
                        'title' => $section->title,
                        'accent' => $section->accent,
                        'body' => $section->body,
                        'cta_label' => $section->cta_label,
                        'cta_url' => $section->cta_url,
                        'image_url' => $section->image ? $this->resolveImageUrl($section->image) : null,
                        'layout' => $section->layout,
                        'theme' => $section->theme,
                        'position' => $section->position,
                    ];
                })
                ->groupBy('position');
        } catch (Throwable) {
            return collect();
        }
    }

    public function faqs(bool $onlyActive = true): Collection
    {
        if (! $this->canUseDatabase() || ! Schema::hasTable('faq_items')) {
            return collect();
        }

        try {
            $query = FaqItem::query()->orderBy('sort_order')->orderBy('id');
            if ($onlyActive) {
                $query->where('is_active', true);
            }

            return $query->get();
        } catch (Throwable) {
            return collect();
        }
    }

    public function resolveImageUrl(?string $path): string
    {
        $trimmed = trim((string) $path);

        if ($trimmed === '') {
            return asset('images/hero-bouquet.jpg');
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'uploads/') || str_starts_with($trimmed, 'images/')) {
            return asset($trimmed);
        }

        return asset('images/'.$trimmed);
    }

    public function storeUploadedImage(UploadedFile $file, string $folder = 'general'): string
    {
        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $folder) ?: 'general';
        $targetDir = public_path('uploads/'.$safeFolder);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = now()->format('YmdHis').'-'.Str::lower(Str::random(8)).'.'.$extension;
        $file->move($targetDir, $filename);

        return 'uploads/'.$safeFolder.'/'.$filename;
    }

    public function deleteUploadedImage(?string $path): void
    {
        $trimmed = trim((string) $path);
        if (! str_starts_with($trimmed, 'uploads/')) {
            return;
        }

        $fullPath = public_path($trimmed);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    private function formatProductArray(array $product): array
    {
        $price = $product['price'] ?? null;

        return [
            ...$product,
            'image_url' => $this->resolveImageUrl($product['image'] ?? ''),
            'price_label' => $price
                ? 'Rp '.number_format((int) $price, 0, ',', '.')
                : 'Harga menyesuaikan',
            'order_url' => route('order.create', ['produk' => $product['slug']]),
        ];
    }
}
