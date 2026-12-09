<?php

namespace Tests\Feature;

use App\Models\DailyCapacity;
use App\Models\Order;
use App\Models\VoucherUsage;
use App\Services\CapacityService;
use App\Services\OrderStatusService;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Concerns\BuildsShopData;

class CapacityOrderStatusTest extends FeatureTestCase
{
    use BuildsShopData;

    private function capacity(): CapacityService
    {
        return app(CapacityService::class);
    }

    private function statuses(): OrderStatusService
    {
        return app(OrderStatusService::class);
    }

    private function date(int $days = 5): string
    {
        return CarbonImmutable::today()->addDays($days)->toDateString();
    }

    public function test_capacity_resolution_priority(): void
    {
        $category = $this->makeCategory(['default_daily_capacity' => 10]);
        $this->setSetting('capacity.default_daily', '20');

        $this->assertSame(10, $this->capacity()->resolveMax($category->id, $this->date()));

        DailyCapacity::query()->create([
            'date' => $this->date(),
            'category_id' => $category->id,
            'capacity_max' => 5,
            'reserved_units' => 0,
        ]);

        $this->assertSame(5, $this->capacity()->resolveMax($category->id, $this->date()));
    }

    public function test_capacity_falls_back_to_setting_then_unlimited(): void
    {
        $category = $this->makeCategory(['default_daily_capacity' => null]);

        $this->assertNull($this->capacity()->resolveMax($category->id, $this->date()));

        $this->setSetting('capacity.default_daily', '25');

        $this->assertSame(25, $this->capacity()->resolveMax($category->id, $this->date()));
    }

    public function test_reserve_and_release_update_reserved_units(): void
    {
        $user = $this->customerUser();
        $category = $this->makeCategory(['default_daily_capacity' => 10]);
        $product = $this->makeProduct($category, ['capacity_units' => 2]);
        $order = $this->makeOrder($user->customer);
        $this->addOrderItem($order, $product, 3);

        $this->capacity()->reserve($order);

        $snapshot = $this->capacity()->snapshot($category->id, $order->event_date->toDateString());
        $this->assertSame(6, $snapshot['reserved']);
        $this->assertSame(4, $snapshot['remaining']);
        $this->assertSame(60.0, $snapshot['percent']);

        $this->capacity()->release($order);

        $snapshot = $this->capacity()->snapshot($category->id, $order->event_date->toDateString());
        $this->assertSame(0, $snapshot['reserved']);
    }

    public function test_reserve_throws_when_capacity_exceeded(): void
    {
        $user = $this->customerUser();
        $category = $this->makeCategory(['default_daily_capacity' => 1]);
        $product = $this->makeProduct($category, ['capacity_units' => 1]);
        $order = $this->makeOrder($user->customer);
        $this->addOrderItem($order, $product, 2);

        $this->expectException(ValidationException::class);
        $this->capacity()->reserve($order);
    }

    public function test_cancel_releases_capacity_and_voucher(): void
    {
        $user = $this->customerUser();
        $category = $this->makeCategory(['default_daily_capacity' => 10]);
        $product = $this->makeProduct($category);
        $voucher = $this->makeVoucher(['used_count' => 1]);
        $order = $this->makeOrder($user->customer, ['voucher_id' => $voucher->id]);
        $this->addOrderItem($order, $product, 2);
        $this->capacity()->reserve($order);

        VoucherUsage::query()->create([
            'voucher_id' => $voucher->id,
            'order_id' => $order->id,
            'customer_id' => $user->customer->id,
            'used_at' => now(),
            'released_at' => null,
        ]);

        $this->statuses()->cancel($order->fresh(), $user, 'Acara batal', 'customer');

        $order->refresh();
        $this->assertSame('dibatalkan', $order->status);
        $this->assertSame($user->id, $order->cancelled_by_user_id);

        $snapshot = $this->capacity()->snapshot($category->id, $order->event_date->toDateString());
        $this->assertSame(0, $snapshot['reserved']);
        $this->assertSame(0, $voucher->fresh()->used_count);
    }

    public function test_bank_transfer_order_cannot_skip_payment_verification(): void
    {
        $user = $this->customerUser();
        $order = $this->makeOrder($user->customer, ['payment_method' => 'bank_transfer']);

        $this->assertSame([], $this->statuses()->nextStatuses($order));
    }

    public function test_cod_order_can_be_confirmed_without_transfer_proof(): void
    {
        $user = $this->customerUser();
        $order = $this->makeOrder($user->customer, ['payment_method' => 'cod']);

        $this->assertContains('dikonfirmasi', $this->statuses()->nextStatuses($order));
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer);

        $this->expectException(ValidationException::class);
        $this->statuses()->transition($order, 'diproses', $admin);
    }

    public function test_order_cannot_be_completed_before_fully_paid(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, [
            'status' => 'dikirim_diambil',
            'total_amount' => 100000,
            'amount_paid' => 0,
        ]);

        $this->expectException(ValidationException::class);
        $this->statuses()->transition($order, 'selesai', $admin);
    }

    public function test_fully_paid_order_can_be_completed(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, [
            'status' => 'dikirim_diambil',
            'total_amount' => 100000,
            'amount_paid' => 100000,
        ]);

        $this->statuses()->transition($order, 'selesai', $admin);

        $this->assertSame('selesai', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'to_status' => 'selesai',
        ]);
    }
}
