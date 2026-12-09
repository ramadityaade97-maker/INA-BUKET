<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderFormConfigController extends Controller
{
    public function edit(SiteContentService $content): View
    {
        $settings = $content->settings();

        return view('admin.order-form.edit', [
            'settings' => $settings,
            'budgetsText' => implode("\n", (array) ($settings['order_budgets'] ?? [])),
            'quickNotesText' => implode("\n", (array) ($settings['order_quick_notes'] ?? [])),
        ]);
    }

    public function update(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'order_eyebrow' => ['nullable', 'string', 'max:80'],
            'order_heading' => ['required', 'string', 'max:80'],
            'order_heading_accent' => ['nullable', 'string', 'max:80'],
            'order_lead' => ['required', 'string', 'max:500'],
            'budgets_text' => ['required', 'string', 'max:2000'],
            'quick_notes_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $budgets = collect(preg_split('/\r\n|\r|\n/', $validated['budgets_text']))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $quickNotes = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['quick_notes_text'] ?? '')))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $content->putMany([
            'order_eyebrow' => $validated['order_eyebrow'] ?? 'Form Pemesanan',
            'order_heading' => $validated['order_heading'],
            'order_heading_accent' => $validated['order_heading_accent'] ?? '',
            'order_lead' => $validated['order_lead'],
            'order_budgets' => $budgets !== [] ? $budgets : config('inabuket.order_budgets'),
            'order_quick_notes' => $quickNotes !== [] ? $quickNotes : SiteContentService::DEFAULT_QUICK_NOTES,
        ]);

        return redirect()
            ->route('admin.order-form.edit')
            ->with('admin_success', 'Pengaturan halaman Pesan Sekarang berhasil disimpan.');
    }
}
