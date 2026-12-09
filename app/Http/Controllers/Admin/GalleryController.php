<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function index(SiteContentService $content): View
    {
        $items = GalleryItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (GalleryItem $item) use ($content): GalleryItem {
                $item->setAttribute('image_url', $content->resolveImageUrl($item->image));

                return $item;
            });

        return view('admin.gallery.index', [
            'items' => $items,
            'variants' => GalleryItem::VARIANTS,
        ]);
    }

    public function store(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => ['required', 'string', 'max:120'],
            'alt' => ['nullable', 'string', 'max:255'],
            'variant' => ['required', Rule::in(array_keys(GalleryItem::VARIANTS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'image_file.required' => 'Pilih foto galeri yang akan diunggah.',
        ]);

        $imagePath = $content->storeUploadedImage($request->file('image_file'), 'gallery');

        GalleryItem::query()->create([
            'caption' => $validated['caption'],
            'alt' => $validated['alt'] ?: $validated['caption'],
            'variant' => $validated['variant'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? GalleryItem::query()->count() + 1),
        ]);

        return redirect()
            ->route('admin.gallery.index')
            ->with('admin_success', 'Foto galeri "'.$validated['caption'].'" berhasil ditambahkan.');
    }

    public function update(Request $request, GalleryItem $gallery, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => ['required', 'string', 'max:120'],
            'alt' => ['nullable', 'string', 'max:255'],
            'variant' => ['required', Rule::in(array_keys(GalleryItem::VARIANTS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $gallery->image;
        if ($request->hasFile('image_file')) {
            $content->deleteUploadedImage($gallery->image);
            $imagePath = $content->storeUploadedImage($request->file('image_file'), 'gallery');
        }

        $gallery->update([
            'caption' => $validated['caption'],
            'alt' => $validated['alt'] ?: $validated['caption'],
            'variant' => $validated['variant'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.gallery.index')
            ->with('admin_success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $gallery, SiteContentService $content): RedirectResponse
    {
        $content->deleteUploadedImage($gallery->image);
        $gallery->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('admin_success', 'Foto galeri telah dihapus.');
    }
}
