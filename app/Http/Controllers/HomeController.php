<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama INA BUKET.
     */
    public function __invoke(): View
    {
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('inabuket.whatsapp'));
        $whatsappBase = 'https://wa.me/'.$whatsappNumber.'?text=';

        $products = collect(config('inabuket.products'))
            ->map(fn (array $product): array => [
                ...$product,
                'image_url' => asset('images/'.$product['image']),
                'price_label' => $product['price'] ? 'Rp '.number_format((int) $product['price'], 0, ',', '.') : 'Harga menyesuaikan',
                'order_url' => route('order.create', ['produk' => $product['slug']]),
            ]);

        $gallery = collect(config('inabuket.gallery'))
            ->map(fn (array $item): array => [
                ...$item,
                'image_url' => asset('images/'.$item['image']),
            ]);

        $brand = config('inabuket.brand');

        return view('home', [
            'brand' => $brand,
            'categories' => config('inabuket.categories'),
            'products' => $products,
            'advantages' => config('inabuket.advantages'),
            'steps' => config('inabuket.steps'),
            'gallery' => $gallery,
            'testimonials' => config('inabuket.testimonials'),
            'whatsappBase' => $whatsappBase,
            'defaultWhatsappUrl' => $whatsappBase.rawurlencode(config('inabuket.whatsapp_message')),
            'mapsUrl' => $brand['maps_url'],
        ]);
    }
}
