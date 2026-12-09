<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request, SiteContentService $content): View|RedirectResponse
    {
        if ($request->session()->get('inabuket_admin_authenticated') === true) {
            return redirect()->route('admin.dashboard');
        }

        $usingDefaultCredentials = $this->isUsingDefaultCredentials($content);

        return view('admin.auth.login', [
            'usingDefaultCredentials' => $usingDefaultCredentials,
        ]);
    }

    public function login(Request $request, SiteContentService $content): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:120'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! $this->verifyCredentials($validated['username'], $validated['password'], $content)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password tidak sesuai.']);
        }

        $request->session()->regenerate();
        $request->session()->put('inabuket_admin_authenticated', true);
        $request->session()->put('inabuket_admin_user', $validated['username']);

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('admin_success', 'Selamat datang di Back Office INA BUKET.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'inabuket_admin_authenticated',
            'inabuket_admin_user',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('admin_success', 'Kamu berhasil keluar dari Back Office.');
    }

    private function verifyCredentials(string $username, string $password, SiteContentService $content): bool
    {
        $dbUser = trim((string) $content->get('admin_username', ''));
        $dbHash = trim((string) $content->get('admin_password_hash', ''));

        if ($dbUser !== '' && $dbHash !== '') {
            return hash_equals($dbUser, $username) && Hash::check($password, $dbHash);
        }

        $envUser = (string) config('inabuket.admin.user', 'admin');
        $envPassword = (string) config('inabuket.admin.password', '');

        if ($envPassword !== '') {
            return hash_equals($envUser, $username) && hash_equals($envPassword, $password);
        }

        return hash_equals('admin', $username) && hash_equals('inabuket123', $password);
    }

    private function isUsingDefaultCredentials(SiteContentService $content): bool
    {
        $dbHash = trim((string) $content->get('admin_password_hash', ''));
        $envPassword = (string) config('inabuket.admin.password', '');

        return $dbHash === '' && $envPassword === '';
    }
}
