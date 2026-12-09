<?php

namespace Tests\Feature;

use App\Models\CustomOrder;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\BuildsShopData;

class CustomOrderTest extends FeatureTestCase
{
    use BuildsShopData;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_customer_can_submit_custom_order_with_reference_file(): void
    {
        $user = $this->customerUser();

        $response = $this->actingAs($user)->post(route('customer.custom-orders.store'), [
            'event_type' => 'Pernikahan',
            'product_type' => 'Hantaran',
            'quantity' => 20,
            'budget' => 3000000,
            'event_date' => CarbonImmutable::today()->addDays(14)->toDateString(),
            'theme' => 'Rustic',
            'description' => 'Butuh hantaran dengan tema rustic.',
            'files' => [UploadedFile::fake()->image('referensi.jpg')],
        ]);

        $custom = CustomOrder::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('customer.custom-orders.show', $custom));
        $this->assertSame(CustomOrder::WAITING, $custom->status);
        $this->assertDatabaseHas('custom_order_files', ['custom_order_id' => $custom->id]);
        Storage::disk('local')->assertExists($custom->files()->first()->path);
    }

    public function test_admin_can_send_offer(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $custom = $this->makeCustomOrder($user->customer);

        $this->actingAs($admin)->post(route('admin.custom-orders.offer', $custom), [
            'offer_price' => 2500000,
            'offer_note' => 'Termasuk dekorasi.',
        ])->assertRedirect();

        $custom->refresh();
        $this->assertSame(CustomOrder::OFFERED, $custom->status);
        $this->assertSame(2500000.0, (float) $custom->offer_price);
        $this->assertNotNull($custom->offered_at);
    }

    public function test_admin_cannot_send_offer_twice(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $custom = $this->makeCustomOrder($user->customer, [
            'status' => CustomOrder::OFFERED,
            'offer_price' => 1000000,
        ]);

        $this->actingAs($admin)->post(route('admin.custom-orders.offer', $custom), [
            'offer_price' => 2000000,
        ])->assertSessionHasErrors('offer_price');

        $this->assertSame(1000000.0, (float) $custom->fresh()->offer_price);
    }

    public function test_customer_can_accept_offer_and_convert_to_order(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $custom = $this->makeCustomOrder($user->customer);

        $this->actingAs($admin)->post(route('admin.custom-orders.offer', $custom), [
            'offer_price' => 1500000,
        ]);

        $this->actingAs($user)->post(route('customer.custom-orders.respond', $custom), [
            'decision' => 'accept',
        ])->assertRedirect();

        $this->assertSame(CustomOrder::ACCEPTED, $custom->fresh()->status);

        $response = $this->actingAs($user)->post(route('customer.custom-orders.convert', $custom), [
            'event_date' => CarbonImmutable::today()->addDays(15)->toDateString(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
        ]);

        $order = Order::query()->latest('id')->firstOrFail();
        $response->assertRedirect(route('customer.orders.show', $order));

        $this->assertSame(1500000.0, (float) $order->total_amount);
        $this->assertSame($custom->id, $order->custom_order_id);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame('menunggu_pembayaran', $order->status);
    }

    public function test_customer_can_reject_offer(): void
    {
        $user = $this->customerUser();
        $custom = $this->makeCustomOrder($user->customer, [
            'status' => CustomOrder::OFFERED,
            'offer_price' => 1000000,
        ]);

        $this->actingAs($user)->post(route('customer.custom-orders.respond', $custom), [
            'decision' => 'reject',
        ])->assertRedirect();

        $this->assertSame(CustomOrder::REJECTED, $custom->fresh()->status);
    }

    public function test_cannot_convert_before_customer_accepts(): void
    {
        $user = $this->customerUser();
        $custom = $this->makeCustomOrder($user->customer, [
            'status' => CustomOrder::OFFERED,
            'offer_price' => 1000000,
        ]);

        $this->actingAs($user)->post(route('customer.custom-orders.convert', $custom), [
            'event_date' => CarbonImmutable::today()->addDays(15)->toDateString(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
        ])->assertForbidden();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_other_customer_cannot_access_custom_order(): void
    {
        $owner = $this->customerUser();
        $other = $this->customerUser();
        $custom = $this->makeCustomOrder($owner->customer, [
            'status' => CustomOrder::OFFERED,
            'offer_price' => 1000000,
        ]);

        $this->actingAs($other)->get(route('customer.custom-orders.show', $custom))->assertForbidden();
        $this->actingAs($other)->post(route('customer.custom-orders.respond', $custom), [
            'decision' => 'accept',
        ])->assertForbidden();
    }

    public function test_customer_can_cancel_pending_custom_order(): void
    {
        $user = $this->customerUser();
        $custom = $this->makeCustomOrder($user->customer);

        $this->actingAs($user)->post(route('customer.custom-orders.cancel', $custom), [
            'reason' => 'Acara dibatalkan',
        ])->assertRedirect();

        $this->assertSame(CustomOrder::CANCELLED, $custom->fresh()->status);
    }
}
