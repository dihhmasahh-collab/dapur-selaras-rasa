<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\BuildsShopData;

class PaymentTest extends FeatureTestCase
{
    use BuildsShopData;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_customer_can_upload_payment_proof(): void
    {
        $user = $this->customerUser();
        $order = $this->makeOrder($user->customer, ['total_amount' => 100000]);

        $this->actingAs($user)->post(route('customer.payments.upload', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertSame('full', $payment->stage);
        $this->assertSame(100000.0, (float) $payment->amount);
        $this->assertNotNull($payment->proof_path);
        Storage::disk('local')->assertExists($payment->proof_path);
    }

    public function test_admin_verification_marks_order_as_paid(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, ['total_amount' => 100000]);

        $this->actingAs($user)->post(route('customer.payments.upload', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.payments.verify', $payment))->assertRedirect();

        $payment->refresh();
        $order->refresh();

        $this->assertSame('verified', $payment->status);
        $this->assertSame($admin->id, $payment->verified_by_user_id);
        $this->assertSame(100000.0, (float) $order->amount_paid);
        $this->assertSame('pembayaran_diverifikasi', $order->status);
        $this->assertTrue($order->isFullyPaid());
    }

    public function test_admin_can_reject_payment_with_reason(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, ['total_amount' => 100000]);

        $this->actingAs($user)->post(route('customer.payments.upload', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'Nominal tidak sesuai',
        ])->assertRedirect();

        $payment->refresh();
        $this->assertSame('rejected', $payment->status);
        $this->assertSame('Nominal tidak sesuai', $payment->rejection_reason);
        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);
    }

    public function test_reject_requires_a_reason(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, ['total_amount' => 100000]);
        $payment = Payment::query()->create([
            'order_id' => $order->id,
            'method' => 'bank_transfer',
            'stage' => 'full',
            'amount' => 100000,
            'status' => 'pending',
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_customer_cannot_view_other_customers_order(): void
    {
        $owner = $this->customerUser();
        $other = $this->customerUser();
        $order = $this->makeOrder($owner->customer);

        $this->actingAs($other)->get(route('customer.orders.show', $order))->assertForbidden();
        $this->actingAs($other)->get(route('customer.payments.show', $order))->assertForbidden();
    }

    public function test_cannot_upload_proof_for_cod_order(): void
    {
        $user = $this->customerUser();
        $order = $this->makeOrder($user->customer, ['payment_method' => 'cod', 'payment_due_at' => null]);

        $this->actingAs($user)->post(route('customer.payments.upload', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_cannot_upload_proof_for_cancelled_order(): void
    {
        $user = $this->customerUser();
        $order = $this->makeOrder($user->customer, ['status' => 'dibatalkan']);

        $this->actingAs($user)->post(route('customer.payments.upload', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertForbidden();

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_admin_records_cod_settlement(): void
    {
        $user = $this->customerUser();
        $admin = $this->adminUser();
        $order = $this->makeOrder($user->customer, [
            'payment_method' => 'cod',
            'total_amount' => 75000,
            'payment_due_at' => null,
        ]);

        $this->actingAs($admin)->post(route('admin.orders.cod', $order))->assertRedirect();

        $order->refresh();
        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        $this->assertSame(75000.0, (float) $order->amount_paid);
        $this->assertTrue($order->isFullyPaid());
        $this->assertSame('cod', $payment->method);
        $this->assertSame('verified', $payment->status);
    }
}
