<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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
}
