<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'meta' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        Testimonial::query()->create([
            'name' => $validated['name'],
            'meta' => $validated['meta'] ?? '',
            'quote' => $validated['quote'],
            'is_featured' => $request->boolean('is_featured'),
            'is_placeholder' => false,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? Testimonial::query()->count() + 1),
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('admin_success', 'Testimoni dari "'.$validated['name'].'" berhasil ditambahkan.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'meta' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $testimonial->update([
            'name' => $validated['name'],
            'meta' => $validated['meta'] ?? '',
            'quote' => $validated['quote'],
            'is_featured' => $request->boolean('is_featured'),
            'is_placeholder' => $request->boolean('is_placeholder'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('admin_success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('admin_success', 'Testimoni telah dihapus.');
    }
}
