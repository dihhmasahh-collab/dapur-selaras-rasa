<?php

namespace Tests\Feature;

use App\Models\Voucher;
use Carbon\CarbonImmutable;
use Tests\Feature\Concerns\BuildsShopData;

class AdminCrudTest extends FeatureTestCase
{
    use BuildsShopData;

    public function test_admin_can_create_category(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'description' => 'Deskripsi singkat.',
            'capacity_unit' => 'porsi',
            'default_daily_capacity' => 40,
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'default_daily_capacity' => 40,
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_create_percent_voucher(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('admin.vouchers.store'), [
            'code' => 'diskon20',
            'type' => 'percent',
            'value' => 20,
            'min_purchase' => 50000,
            'max_discount' => 20000,
            'quota' => 100,
            'per_customer_limit' => 1,
            'is_active' => '1',
        ])->assertRedirect();

        $voucher = Voucher::query()->where('code', 'DISKON20')->firstOrFail();

        $this->assertSame('percent', $voucher->type);
        $this->assertSame(20.0, (float) $voucher->value);
        $this->assertSame(20000.0, (float) $voucher->max_discount);
        $this->assertTrue((bool) $voucher->is_active);
    }

    public function test_duplicate_voucher_code_is_rejected(): void
    {
        $admin = $this->adminUser();
        $this->makeVoucher(['code' => 'UNIK25']);

        $this->actingAs($admin)->post(route('admin.vouchers.store'), [
            'code' => 'unik25',
            'type' => 'fixed',
            'value' => 5000,
            'min_purchase' => 0,
        ])->assertSessionHasErrors('code');

        $this->assertSame(1, Voucher::query()->where('code', 'UNIK25')->count());
    }

    public function test_admin_can_create_blocked_date(): void
    {
        $admin = $this->adminUser();
        $date = CarbonImmutable::today()->addDays(21)->toDateString();

        $this->actingAs($admin)->post(route('admin.blocked-dates.store'), [
            'date' => $date,
            'is_closed' => '1',
            'note' => 'Libur nasional',
        ])->assertRedirect();

        $this->assertDatabaseHas('blocked_dates', [
            'date' => $date,
            'is_closed' => 1,
            'note' => 'Libur nasional',
        ]);
    }

    public function test_admin_can_toggle_cod_setting(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'values' => [
                'cod_enabled' => '1',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'cod_enabled',
            'value' => '1',
        ]);
    }

    public function test_decimal_setting_is_clamped_to_valid_range(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'values' => [
                'payment.dp_percentage' => '150',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'payment.dp_percentage',
            'value' => '100',
        ]);
    }

    public function test_customer_cannot_create_category(): void
    {
        $customer = $this->customerUser();

        $this->actingAs($customer)->post(route('admin.categories.store'), [
            'name' => 'Tidak Boleh',
            'slug' => 'tidak-boleh',
            'capacity_unit' => 'porsi',
        ])->assertForbidden();

        $this->assertDatabaseMissing('categories', ['slug' => 'tidak-boleh']);
    }
}
