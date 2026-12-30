<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\Feature\Concerns\BuildsShopData;

class AuthenticationTest extends FeatureTestCase
{
    use BuildsShopData;

    public function test_guest_is_redirected_to_login_from_customer_area(): void
    {
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_from_admin_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_customer_can_login_and_is_redirected_to_dashboard(): void
    {
        $user = $this->customerUser([
            'email' => 'login.customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'login.customer@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))->assertRedirect(route('customer.dashboard'));
    }

    public function test_admin_login_lands_on_admin_dashboard(): void
    {
        $admin = $this->adminUser([
            'email' => 'login.admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'login.admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->customerUser([
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'is_active' => false,
        ]);

        $this->post(route('login.store'), [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->customerUser([
            'email' => 'wrongpass@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'wrongpass@example.com',
            'password' => 'nope',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_creates_customer_profile(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'phone' => '081298765432',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'baru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertDatabaseHas('customers', ['user_id' => $user->id]);
    }

    public function test_customer_cannot_open_admin_area(): void
    {
        $this->actingAs($this->customerUser())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_cannot_open_customer_area(): void
    {
        $this->actingAs($this->adminUser())->get(route('customer.dashboard'))->assertForbidden();
    }

    public function test_logout_ends_session(): void
    {
        $user = $this->customerUser();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_login_page_is_accessible(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Masuk sebagai admin');
    }

    public function test_admin_can_login_through_admin_page(): void
    {
        $admin = $this->adminUser([
            'email' => 'panel.admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'panel.admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_cannot_login_through_admin_page(): void
    {
        $this->customerUser([
            'email' => 'bukan.admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'bukan.admin@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_forgot_password_page_is_accessible(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Lupa password');
    }

    public function test_reset_password_email_body_renders_correctly(): void
    {
        $user = $this->adminUser(['name' => 'Admin Dapur', 'email' => 'email.admin@example.com']);

        $mail = (new ResetPasswordNotification('contoh-token'))->toMail($user)->render();

        $this->assertStringContainsString('Atur Ulang Password', $mail);
        $this->assertStringContainsString('contoh-token', $mail);
        $this->assertStringContainsString('Admin Dapur', $mail);
    }

    public function test_admin_can_request_password_reset_link(): void
    {
        Notification::fake();

        $admin = $this->adminUser(['email' => 'lupa.admin@example.com']);

        $this->post(route('password.email'), ['email' => 'lupa.admin@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        Notification::assertSentTo($admin, ResetPasswordNotification::class);
    }

    public function test_unknown_email_still_gets_generic_success_message(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidak.ada@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        Notification::assertNothingSent();
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = $this->customerUser(['email' => 'reset.user@example.com']);
        $token = Password::broker()->createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Atur ulang password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Passwordbaru123',
            'password_confirmation' => 'Passwordbaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('Passwordbaru123', $user->fresh()->password));
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = $this->customerUser(['email' => 'reset.invalid@example.com']);

        $this->post(route('password.update'), [
            'token' => 'token-palsu',
            'email' => $user->email,
            'password' => 'Passwordbaru123',
            'password_confirmation' => 'Passwordbaru123',
        ])->assertSessionHasErrors('email');

        $this->assertFalse(Hash::check('Passwordbaru123', $user->fresh()->password));
    }
}
