<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Support\SettingService;

class PricingService
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    public function unitPrice(ProductVariant $variant): float
    {
        $variant->loadMissing('product');

        return round((float) $variant->product->price_base + (float) $variant->price_adjustment, 2);
    }

    public function grandTotal(float $subtotal, float $discount, float $shipping): float
    {
        return round(max(0, $subtotal - $discount + $shipping), 2);
    }

    public function configuredDpPercentage(): ?float
    {
        $value = $this->settings->float('payment.dp_percentage');

        if ($value === null || $value <= 0 || $value >= 100) {
            return null;
        }

        return round($value, 2);
    }

    public function firstPaymentAmount(Order $order): float
    {
        $total = (float) $order->total_amount;

        if ($order->payment_scheme !== 'dp') {
            return $total;
        }

        $percentage = $order->dp_percentage !== null
            ? (float) $order->dp_percentage
            : ($this->configuredDpPercentage() ?? 0.0);

        return round($total * ($percentage / 100), 2);
    }

    public function remainingAmount(Order $order): float
    {
        return round(max(0, (float) $order->total_amount - (float) $order->amount_paid), 2);
    }

    public function isFullyPaid(Order $order): bool
    {
        return (float) $order->amount_paid + 0.01 >= (float) $order->total_amount;
    }
}
