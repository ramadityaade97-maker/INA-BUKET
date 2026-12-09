<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_backoffice_account_accepts_an_email_as_username(): void
    {
        $this->withSession(['inabuket_admin_authenticated' => true])
            ->put(route('admin.settings.account'), [
                'admin_username' => 'admin@inabuket.com',
                'admin_password' => 'inabuket123',
                'admin_password_confirmation' => 'inabuket123',
            ])
            ->assertRedirect(route('admin.settings.edit', ['tab' => 'account']));

        $this->assertDatabaseHas('site_settings', [
            'key' => 'admin_username',
            'value' => 'admin@inabuket.com',
        ]);

        $passwordHash = DB::table('site_settings')
            ->where('key', 'admin_password_hash')
            ->value('value');
        $this->assertTrue(Hash::check('inabuket123', $passwordHash));

        $this->flushSession();
        $this->post(route('admin.login.submit'), [
            'username' => 'admin@inabuket.com',
            'password' => 'inabuket123',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('inabuket_admin_authenticated', true);
    }
}
