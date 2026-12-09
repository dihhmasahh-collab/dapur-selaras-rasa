<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use App\Services\VoucherService;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Concerns\BuildsShopData;

class VoucherServiceTest extends FeatureTestCase
{
    use BuildsShopData;

    private function service(): VoucherService
    {
        return app(VoucherService::class);
    }

    public function test_percent_voucher_respects_max_discount(): void
    {
        $voucher = $this->makeVoucher([
            'type' => 'percent',
            'value' => 20,
            'max_discount' => 15000,
            'min_purchase' => 0,
        ]);

        $this->assertSame(15000.0, $this->service()->discountFor($voucher, 100000));
    }

    public function test_fixed_voucher_is_capped_at_subtotal(): void
    {
        $voucher = $this->makeVoucher(['type' => 'fixed', 'value' => 200000]);

        $this->assertSame(50000.0, $this->service()->discountFor($voucher, 50000));
    }

    public function test_validate_returns_null_for_empty_code(): void
    {
        $user = $this->customerUser();

        $this->assertNull($this->service()->validate(null, $user->customer, 100000));
        $this->assertNull($this->service()->validate('', $user->customer, 100000));
    }

    public function test_validate_rejects_expired_voucher(): void
    {
        $user = $this->customerUser();
        $voucher = $this->makeVoucher(['expires_at' => now()->subDay()]);

        $this->expectException(ValidationException::class);
        $this->service()->validate($voucher->code, $user->customer, 100000);
    }

    public function test_validate_rejects_exhausted_quota(): void
    {
        $user = $this->customerUser();
        $voucher = $this->makeVoucher(['quota' => 2, 'used_count' => 2]);

        $this->expectException(ValidationException::class);
        $this->service()->validate($voucher->code, $user->customer, 100000);
    }

    public function test_validate_rejects_when_customer_limit_reached(): void
    {
        $user = $this->customerUser();
        $voucher = $this->makeVoucher(['per_customer_limit' => 1]);
        $order = $this->makeOrder($user->customer);

        VoucherUsage::query()->create([
            'voucher_id' => $voucher->id,
            'order_id' => $order->id,
            'customer_id' => $user->customer->id,
            'used_at' => now(),
            'released_at' => null,
        ]);

        $this->expectException(ValidationException::class);
        $this->service()->validate($voucher->code, $user->customer, 100000);
    }

    public function test_validate_rejects_below_minimum_purchase(): void
    {
        $user = $this->customerUser();
        $voucher = $this->makeVoucher(['min_purchase' => 200000]);

        $this->expectException(ValidationException::class);
        $this->service()->validate($voucher->code, $user->customer, 100000);
    }

    public function test_release_for_order_is_idempotent_and_decrements_used_count(): void
    {
        $user = $this->customerUser();
        $voucher = $this->makeVoucher(['used_count' => 1]);
        $order = $this->makeOrder($user->customer);

        VoucherUsage::query()->create([
            'voucher_id' => $voucher->id,
            'order_id' => $order->id,
            'customer_id' => $user->customer->id,
            'used_at' => now(),
            'released_at' => null,
        ]);

        $this->assertTrue($this->service()->releaseForOrder($order));
        $this->assertSame(0, $voucher->fresh()->used_count);
        $this->assertNotNull(VoucherUsage::query()->where('order_id', $order->id)->first()->released_at);

        $this->assertFalse($this->service()->releaseForOrder($order));
        $this->assertSame(0, $voucher->fresh()->used_count);
    }
}
