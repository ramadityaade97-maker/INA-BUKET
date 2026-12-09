<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(SiteContentService $content): View
    {
        $products = Product::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Product $product) use ($content): Product {
                $product->setAttribute('image_url', $content->resolveImageUrl($product->image));

                return $product;
            });

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'sort_order' => Product::query()->count() + 1]),
            'isEdit' => false,
            'imageUrl' => null,
        ]);
    }

    public function store(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $this->validateProduct($request, true);
        $slug = $this->uniqueSlug($validated['name']);
        $categoryLabel = $validated['category_label'] ?: $validated['name'];
        $categorySlug = Str::slug($categoryLabel) ?: $slug;

        $imagePath = $request->hasFile('image_file')
            ? $content->storeUploadedImage($request->file('image_file'), 'products')
            : ($validated['image_preset'] ?: 'product-flower.jpg');

        Product::query()->create([
            'slug' => $slug,
            'name' => $validated['name'],
            'category' => $categorySlug,
            'category_label' => $categoryLabel,
            'description' => $validated['description'],
            'long_description' => $validated['long_description'] ?: $validated['description'],
            'price' => $validated['price'] !== null && $validated['price'] !== '' ? (int) $validated['price'] : null,
            'image' => $imagePath,
            'alt' => $validated['alt'] ?: $validated['name'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('admin_success', 'Produk "'.$validated['name'].'" berhasil ditambahkan.');
    }

    public function edit(Product $product, SiteContentService $content): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'isEdit' => true,
            'imageUrl' => $content->resolveImageUrl($product->image),
        ]);
    }

    public function update(Request $request, Product $product, SiteContentService $content): RedirectResponse
    {
        $validated = $this->validateProduct($request, false);
        $categoryLabel = $validated['category_label'] ?: $validated['name'];
        $categorySlug = Str::slug($categoryLabel) ?: $product->category;

        $imagePath = $product->image;
        if ($request->hasFile('image_file')) {
            $content->deleteUploadedImage($product->image);
            $imagePath = $content->storeUploadedImage($request->file('image_file'), 'products');
        }

        $product->update([
            'name' => $validated['name'],
            'category' => $categorySlug,
            'category_label' => $categoryLabel,
            'description' => $validated['description'],
            'long_description' => $validated['long_description'] ?: $validated['description'],
            'price' => $validated['price'] !== null && $validated['price'] !== '' ? (int) $validated['price'] : null,
            'image' => $imagePath,
            'alt' => $validated['alt'] ?: $validated['name'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('admin_success', 'Produk "'.$product->name.'" berhasil diperbarui.');
    }

    public function destroy(Product $product, SiteContentService $content): RedirectResponse
    {
        $name = $product->name;
        $content->deleteUploadedImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('admin_success', 'Produk "'.$name.'" telah dihapus.');
    }

    private function validateProduct(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:500'],
            'long_description' => ['nullable', 'string', 'max:1500'],
            'price' => ['nullable', 'integer', 'min:0', 'max:99999999'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image_file' => [$isCreate ? 'nullable' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_preset' => ['nullable', 'string', 'max:120'],
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'buket';
        $slug = $base;
        $counter = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
