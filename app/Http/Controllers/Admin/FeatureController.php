<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqItem;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index(SiteContentService $content): View
    {
        return view('admin.features.index', [
            'settings' => $content->settings(),
            'featureKeys' => SiteContentService::FEATURE_KEYS,
            'faqs' => FaqItem::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function updateToggles(Request $request, SiteContentService $content): RedirectResponse
    {
        $payload = [];
        foreach (array_keys(SiteContentService::FEATURE_KEYS) as $key) {
            $payload[$key] = $request->boolean($key);
        }

        $content->putMany($payload);

        return redirect()
            ->route('admin.features.index')
            ->with('admin_success', 'Pengaturan fitur & tampilan section berhasil diperbarui.');
    }

    public function updatePromo(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'promo_badge' => ['nullable', 'string', 'max:40'],
            'promo_text' => ['required', 'string', 'max:200'],
            'promo_cta_label' => ['nullable', 'string', 'max:40'],
            'promo_cta_url' => ['nullable', 'string', 'max:255'],
        ]);

        $content->putMany([
            'show_promo_banner' => $request->boolean('show_promo_banner'),
            'promo_badge' => $validated['promo_badge'] ?? '',
            'promo_text' => $validated['promo_text'],
            'promo_cta_label' => $validated['promo_cta_label'] ?? '',
            'promo_cta_url' => $validated['promo_cta_url'] ?? '',
        ]);

        return redirect()
            ->route('admin.features.index')
            ->with('admin_success', 'Banner promo / pengumuman berhasil disimpan.');
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        FaqItem::query()->create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'is_active' => true,
            'sort_order' => (int) ($validated['sort_order'] ?? FaqItem::query()->count() + 1),
        ]);

        return redirect()
            ->route('admin.features.index', ['tab' => 'faq'])
            ->with('admin_success', 'Pertanyaan FAQ baru berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, FaqItem $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $faq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.features.index', ['tab' => 'faq'])
            ->with('admin_success', 'FAQ berhasil diperbarui.');
    }

    public function destroyFaq(FaqItem $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.features.index', ['tab' => 'faq'])
            ->with('admin_success', 'FAQ telah dihapus.');
    }
}
