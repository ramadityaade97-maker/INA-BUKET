<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomSection;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomSectionController extends Controller
{
    public function index(SiteContentService $content): View
    {
        $sections = CustomSection::query()
            ->orderBy('position')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (CustomSection $section) use ($content): CustomSection {
                $section->setAttribute('image_url', $section->image ? $content->resolveImageUrl($section->image) : null);

                return $section;
            });

        return view('admin.sections.index', [
            'sections' => $sections,
            'layouts' => CustomSection::LAYOUTS,
            'themes' => CustomSection::THEMES,
            'positions' => CustomSection::POSITIONS,
        ]);
    }

    public function create(): View
    {
        return view('admin.sections.form', [
            'section' => new CustomSection([
                'layout' => 'split',
                'theme' => 'blush',
                'position' => 'after_products',
                'is_active' => true,
                'sort_order' => CustomSection::query()->count() + 1,
            ]),
            'isEdit' => false,
            'imageUrl' => null,
            'layouts' => CustomSection::LAYOUTS,
            'themes' => CustomSection::THEMES,
            'positions' => CustomSection::POSITIONS,
        ]);
    }

    public function store(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $this->validateSection($request);

        $imagePath = $request->hasFile('image_file')
            ? $content->storeUploadedImage($request->file('image_file'), 'sections')
            : null;

        CustomSection::query()->create([
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'accent' => $validated['accent'] ?? null,
            'body' => $validated['body'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'image' => $imagePath,
            'layout' => $validated['layout'],
            'theme' => $validated['theme'],
            'position' => $validated['position'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.sections.index')
            ->with('admin_success', 'Custom section "'.$validated['title'].'" berhasil ditambahkan.');
    }

    public function edit(CustomSection $section, SiteContentService $content): View
    {
        return view('admin.sections.form', [
            'section' => $section,
            'isEdit' => true,
            'imageUrl' => $section->image ? $content->resolveImageUrl($section->image) : null,
            'layouts' => CustomSection::LAYOUTS,
            'themes' => CustomSection::THEMES,
            'positions' => CustomSection::POSITIONS,
        ]);
    }

    public function update(Request $request, CustomSection $section, SiteContentService $content): RedirectResponse
    {
        $validated = $this->validateSection($request);

        $imagePath = $section->image;
        if ($request->boolean('remove_image')) {
            $content->deleteUploadedImage($section->image);
            $imagePath = null;
        } elseif ($request->hasFile('image_file')) {
            $content->deleteUploadedImage($section->image);
            $imagePath = $content->storeUploadedImage($request->file('image_file'), 'sections');
        }

        $section->update([
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'accent' => $validated['accent'] ?? null,
            'body' => $validated['body'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'image' => $imagePath,
            'layout' => $validated['layout'],
            'theme' => $validated['theme'],
            'position' => $validated['position'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.sections.index')
            ->with('admin_success', 'Custom section "'.$section->title.'" berhasil diperbarui.');
    }

    public function destroy(CustomSection $section, SiteContentService $content): RedirectResponse
    {
        $title = $section->title;
        $content->deleteUploadedImage($section->image);
        $section->delete();

        return redirect()
            ->route('admin.sections.index')
            ->with('admin_success', 'Custom section "'.$title.'" telah dihapus.');
    }

    private function validateSection(Request $request): array
    {
        return $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'accent' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:3000'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'layout' => ['required', Rule::in(array_keys(CustomSection::LAYOUTS))],
            'theme' => ['required', Rule::in(array_keys(CustomSection::THEMES))],
            'position' => ['required', Rule::in(array_keys(CustomSection::POSITIONS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
