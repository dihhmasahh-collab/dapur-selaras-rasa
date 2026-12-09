<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Promotion;
use App\Models\Voucher;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->with(['banner', 'targets'])
            ->latest()
            ->paginate(9);

        $vouchers = Voucher::query()->active()->orderBy('min_purchase')->get();

        return view('public.promotions', compact('promotions', 'vouchers'));
    }
}
