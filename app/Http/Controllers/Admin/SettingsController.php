<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function edit(SiteContentService $content): View
    {
        return view('admin.settings.edit', [
            'settings' => $content->settings(),
            'defaultTheme' => SiteContentService::DEFAULT_THEME,
            'heroImageUrl' => $content->resolveImageUrl($content->get('hero_image')),
            'aboutMainImageUrl' => $content->resolveImageUrl($content->get('about_image_main')),
            'aboutInsetImageUrl' => $content->resolveImageUrl($content->get('about_image_inset')),
            'logoImageUrl' => $content->get('logo_image') ? $content->resolveImageUrl($content->get('logo_image')) : null,
            'currentAdminUser' => $content->get('admin_username') ?: config('inabuket.admin.user', 'admin'),
        ]);
    }

    public function updateBrand(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:60'],
            'brand_subtitle' => ['nullable', 'string', 'max:80'],
            'brand_tagline' => ['nullable', 'string', 'max:140'],
            'brand_description' => ['required', 'string', 'max:600'],
            'location' => ['required', 'string', 'max:140'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'whatsapp_message' => ['required', 'string', 'max:300'],
            'instagram' => ['nullable', 'string', 'max:60'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $wa = preg_replace('/\D+/', '', $validated['whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62'.substr($wa, 1);
        }

        $data = [
            'brand_name' => $validated['brand_name'],
            'brand_subtitle' => $validated['brand_subtitle'] ?? '',
            'brand_tagline' => $validated['brand_tagline'] ?? '',
            'brand_description' => $validated['brand_description'],
            'location' => $validated['location'],
            'whatsapp' => $wa ?: $content->get('whatsapp'),
            'whatsapp_message' => $validated['whatsapp_message'],
            'instagram' => $validated['instagram'] ?? '',
            'instagram_url' => $validated['instagram_url'] ?? '',
            'maps_url' => $validated['maps_url'] ?? '',
        ];

        if ($request->boolean('remove_logo')) {
            $content->deleteUploadedImage((string) $content->get('logo_image'));
            $data['logo_image'] = '';
        } elseif ($request->hasFile('logo_file')) {
            $content->deleteUploadedImage((string) $content->get('logo_image'));
            $data['logo_image'] = $content->storeUploadedImage($request->file('logo_file'), 'brand');
        }

        $content->putMany($data);

        return redirect()
            ->route('admin.settings.edit', ['tab' => 'brand'])
            ->with('admin_success', 'Identitas brand & kontak berhasil diperbarui.');
    }

    public function updateContent(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['nullable', 'string', 'max:80'],
            'hero_title' => ['required', 'string', 'max:80'],
            'hero_title_accent' => ['nullable', 'string', 'max:80'],
            'hero_title_line2' => ['nullable', 'string', 'max:100'],
            'hero_description' => ['required', 'string', 'max:400'],
            'hero_note' => ['nullable', 'string', 'max:160'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'about_eyebrow' => ['nullable', 'string', 'max:80'],
            'about_title' => ['required', 'string', 'max:80'],
            'about_title_accent' => ['nullable', 'string', 'max:80'],
            'about_description' => ['required', 'string', 'max:500'],
            'about_body_1' => ['nullable', 'string', 'max:800'],
            'about_body_2' => ['nullable', 'string', 'max:800'],
            'about_image_main_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'about_image_inset_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = [
            'hero_eyebrow' => $validated['hero_eyebrow'] ?? '',
            'hero_title' => $validated['hero_title'],
            'hero_title_accent' => $validated['hero_title_accent'] ?? '',
            'hero_title_line2' => $validated['hero_title_line2'] ?? '',
            'hero_description' => $validated['hero_description'],
            'hero_note' => $validated['hero_note'] ?? '',
            'about_eyebrow' => $validated['about_eyebrow'] ?? '',
            'about_title' => $validated['about_title'],
            'about_title_accent' => $validated['about_title_accent'] ?? '',
            'about_description' => $validated['about_description'],
            'about_body_1' => $validated['about_body_1'] ?? '',
            'about_body_2' => $validated['about_body_2'] ?? '',
        ];

        if ($request->hasFile('hero_image_file')) {
            $content->deleteUploadedImage((string) $content->get('hero_image'));
            $data['hero_image'] = $content->storeUploadedImage($request->file('hero_image_file'), 'hero');
        }

        if ($request->hasFile('about_image_main_file')) {
            $content->deleteUploadedImage((string) $content->get('about_image_main'));
            $data['about_image_main'] = $content->storeUploadedImage($request->file('about_image_main_file'), 'about');
        }

        if ($request->hasFile('about_image_inset_file')) {
            $content->deleteUploadedImage((string) $content->get('about_image_inset'));
            $data['about_image_inset'] = $content->storeUploadedImage($request->file('about_image_inset_file'), 'about');
        }

        $content->putMany($data);

        return redirect()
            ->route('admin.settings.edit', ['tab' => 'content'])
            ->with('admin_success', 'Konten Hero & Tentang Kami berhasil disimpan.');
    }

    public function updateTheme(Request $request, SiteContentService $content): RedirectResponse
    {
        if ($request->boolean('reset_theme')) {
            $content->putMany(SiteContentService::DEFAULT_THEME);

            return redirect()
                ->route('admin.settings.edit', ['tab' => 'theme'])
                ->with('admin_success', 'Palet warna dikembalikan ke tema bawaan INA BUKET.');
        }

        $rules = [];
        foreach (array_keys(SiteContentService::DEFAULT_THEME) as $key) {
            $rules[$key] = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
        }

        $validated = $request->validate($rules);
        $content->putMany($validated);

        return redirect()
            ->route('admin.settings.edit', ['tab' => 'theme'])
            ->with('admin_success', 'Tema warna website berhasil diperbarui.');
    }

    public function updateAccount(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'admin_username' => [
                'required',
                'string',
                'min:3',
                'max:60',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! preg_match('/^[A-Za-z0-9_-]+$/', $value) && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $fail('Username harus berupa username valid atau alamat email.');
                    }
                },
            ],
            'admin_password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ], [
            'admin_password.min' => 'Password baru minimal 6 karakter.',
            'admin_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $content->putMany([
            'admin_username' => $validated['admin_username'],
            'admin_password_hash' => Hash::make($validated['admin_password']),
        ]);

        $request->session()->put('inabuket_admin_user', $validated['admin_username']);

        return redirect()
            ->route('admin.settings.edit', ['tab' => 'account'])
            ->with('admin_success', 'Username & password Back Office berhasil diperbarui.');
    }
}
