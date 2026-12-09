<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomSection;
use App\Models\FaqItem;
use App\Models\GalleryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(SiteContentService $content): View
    {
        $recentOrders = Order::query()->latest()->limit(6)->get();
        $newOrdersCount = Order::query()->where('status', 'baru')->count();
        $totalOrders = Order::query()->count();

        $activeFeatures = collect(SiteContentService::FEATURE_KEYS)
            ->filter(fn ($meta, $key) => (bool) $content->get($key, false))
            ->count();

        return view('admin.dashboard', [
            'stats' => [
                'total_orders' => $totalOrders,
                'new_orders' => $newOrdersCount,
                'products' => Product::query()->where('is_active', true)->count(),
                'gallery' => GalleryItem::query()->where('is_active', true)->count(),
                'testimonials' => Testimonial::query()->where('is_active', true)->count(),
                'custom_sections' => CustomSection::query()->where('is_active', true)->count(),
                'faqs' => FaqItem::query()->where('is_active', true)->count(),
                'active_features' => $activeFeatures,
                'total_features' => count(SiteContentService::FEATURE_KEYS),
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
