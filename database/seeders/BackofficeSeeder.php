<?php

namespace Database\Seeders;

use App\Models\FaqItem;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class BackofficeSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::query()->count() === 0) {
            foreach (config('inabuket.products', []) as $index => $product) {
                Product::query()->create([
                    'slug' => $product['slug'],
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'category_label' => $product['category_label'],
                    'description' => $product['description'],
                    'long_description' => $product['long_description'] ?? $product['description'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'alt' => $product['alt'] ?? $product['name'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (GalleryItem::query()->count() === 0) {
            foreach (config('inabuket.gallery', []) as $index => $item) {
                GalleryItem::query()->create([
                    'caption' => $item['caption'],
                    'image' => $item['image'],
                    'alt' => $item['alt'] ?? $item['caption'],
                    'variant' => $item['variant'] ?? 'square',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (Testimonial::query()->count() === 0) {
            foreach (config('inabuket.testimonials', []) as $index => $testimonial) {
                Testimonial::query()->create([
                    'quote' => $testimonial['quote'],
                    'name' => $testimonial['name'],
                    'meta' => $testimonial['meta'] ?? '',
                    'is_featured' => $index === 1,
                    'is_placeholder' => (bool) ($testimonial['placeholder'] ?? false),
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (FaqItem::query()->count() === 0) {
            $faqs = [
                [
                    'question' => 'Berapa hari sebelumnya sebaiknya memesan buket?',
                    'answer' => 'Untuk buket custom dengan pilihan bunga atau warna tertentu, kami sarankan memesan minimal H-2 agar ketersediaan bunga dan wrapping dapat disiapkan dengan optimal. Untuk pesanan mendadak, silakan chat admin terlebih dahulu.',
                ],
                [
                    'question' => 'Apakah warna wrapping, bunga, dan pita bisa custom?',
                    'answer' => 'Ya, semua rangkaian di Ina Buket bisa disesuaikan warnanya, jenis bunga/isi, ukuran, hingga tulisan kartu ucapan sesuai konsep dan anggaran yang kamu inginkan.',
                ],
                [
                    'question' => 'Apakah pesanan bisa dikirim ke area Denpasar dan sekitarnya?',
                    'answer' => 'Bisa. Kamu dapat memilih ambil sendiri di area Sesetan, Denpasar Selatan, atau dikirim melalui kurir. Detail titik lokasi maupun estimasi ongkir akan dikonfirmasi langsung oleh admin via WhatsApp.',
                ],
                [
                    'question' => 'Bagaimana sistem pembayaran pesanan?',
                    'answer' => 'Website tidak memproses pembayaran otomatis. Setelah form dikirim, admin akan mengonfirmasi ketersediaan, harga final, serta detail pembayaran melalui WhatsApp.',
                ],
            ];

            foreach ($faqs as $index => $faq) {
                FaqItem::query()->create([
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
