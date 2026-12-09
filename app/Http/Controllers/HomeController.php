<?php

namespace App\Http\Controllers;

use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(SiteContentService $content): View
    {
        $settings = $content->settings();
        $brand = $content->brand();

        return view('home', [
            'brand' => $brand,
            'siteSettings' => $settings,
            'categories' => $content->categories(),
            'products' => $content->products(true),
            'advantages' => config('inabuket.advantages'),
            'steps' => config('inabuket.steps'),
            'gallery' => $content->gallery(true),
            'testimonials' => $content->testimonials(true),
            'faqs' => $content->faqs(true),
            'customSections' => $content->customSectionsByPosition(),
            'heroImageUrl' => $content->resolveImageUrl($settings['hero_image'] ?? 'hero-bouquet.jpg'),
            'aboutMainImageUrl' => $content->resolveImageUrl($settings['about_image_main'] ?? 'about-atelier.jpg'),
            'aboutInsetImageUrl' => $content->resolveImageUrl($settings['about_image_inset'] ?? 'product-gift.jpg'),
            'whatsappBase' => $content->whatsappBaseUrl(),
            'defaultWhatsappUrl' => $content->defaultWhatsappUrl(),
            'mapsUrl' => $brand['maps_url'],
        ]);
    }
}
