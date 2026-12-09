<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VoucherRequest;
use App\Models\Voucher;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $vouchers = Voucher::query()
            ->when($request->filled('q'), fn ($q) => $q->where('code', 'like', '%' . $request->string('q')->toString() . '%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function store(VoucherRequest $request): RedirectResponse
    {
        $voucher = Voucher::query()->create($this->payload($request));
        $this->audit->record('voucher.created', $voucher, null, $voucher->only(['code', 'type', 'value', 'quota']));

        return back()->with('success', 'Voucher dibuat.');
    }

    public function update(VoucherRequest $request, Voucher $voucher): RedirectResponse
    {
        $old = $voucher->only(['code', 'type', 'value', 'quota', 'is_active']);
        $voucher->update($this->payload($request));
        $this->audit->record('voucher.updated', $voucher, $old, $voucher->only(['code', 'type', 'value', 'quota', 'is_active']));

        return back()->with('success', 'Voucher diperbarui.');
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        if ($voucher->orders()->whereNotIn('status', ['dibatalkan'])->exists()) {
            $voucher->update(['is_active' => false]);

            return back()->with('success', 'Voucher pernah dipakai pada pesanan aktif, jadi hanya dinonaktifkan.');
        }

        $voucher->delete();
        $this->audit->record('voucher.deleted', $voucher, ['code' => $voucher->code], null);

        return back()->with('success', 'Voucher dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(VoucherRequest $request): array
    {
        return [
            'code' => strtoupper(trim((string) $request->input('code'))),
            'type' => $request->input('type'),
            'value' => $request->input('value'),
            'min_purchase' => $request->input('min_purchase'),
            'max_discount' => $request->input('max_discount'),
            'quota' => $request->input('quota'),
            'per_customer_limit' => $request->input('per_customer_limit'),
            'starts_at' => $request->input('starts_at') ?: null,
            'expires_at' => $request->input('expires_at') ?: null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
