<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\PromotionTarget;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $promotions = Promotion::query()
            ->with(['banner', 'targets'])
            ->latest()
            ->paginate(15);

        $banners = Banner::query()->orderBy('sort_order')->get();
        $products = Product::query()->orderBy('name')->get(['id', 'name']);
        $categories = Category::query()->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.promotions.index', compact('promotions', 'banners', 'products', 'categories'));
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $promotion = Promotion::query()->create($this->payload($request));
            $this->syncTargets($promotion, $request);
            $this->audit->record('promotion.created', $promotion, null, $promotion->only(['title', 'type', 'discount_value']));
        });

        return back()->with('success', 'Promo dibuat.');
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        DB::transaction(function () use ($request, $promotion) {
            $old = $promotion->only(['title', 'type', 'discount_value', 'is_active']);
            $promotion->update($this->payload($request));
            $this->syncTargets($promotion, $request);
            $this->audit->record('promotion.updated', $promotion, $old, $promotion->only(['title', 'type', 'discount_value', 'is_active']));
        });

        return back()->with('success', 'Promo diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();
        $this->audit->record('promotion.deleted', $promotion, ['title' => $promotion->title], null);

        return back()->with('success', 'Promo dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PromotionRequest $request): array
    {
        return [
            'title' => $request->string('title')->trim()->value(),
            'type' => $request->input('type'),
            'discount_type' => $request->input('discount_type'),
            'discount_value' => $request->input('discount_value'),
            'starts_at' => $request->input('starts_at') ?: null,
            'ends_at' => $request->input('ends_at') ?: null,
            'is_active' => $request->boolean('is_active'),
            'banner_id' => $request->input('banner_id'),
        ];
    }

    private function syncTargets(Promotion $promotion, PromotionRequest $request): void
    {
        PromotionTarget::query()->where('promotion_id', $promotion->id)->delete();

        $type = $request->input('target_type');
        $ids = $request->input('target_ids', []);

        if (empty($type) || empty($ids)) {
            return;
        }

        if ($type === 'product') {
            $valid = Product::query()->whereIn('id', $ids)->pluck('id')->all();
        } else {
            $valid = Category::query()->whereIn('id', $ids)->pluck('id')->all();
        }

        foreach (array_unique($valid) as $id) {
            PromotionTarget::query()->create([
                'promotion_id' => $promotion->id,
                'target_type' => $type,
                'target_id' => $id,
            ]);
        }
    }
}
