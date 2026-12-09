<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BankAccountRequest;
use App\Models\BankAccount;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $banks = BankAccount::query()->orderBy('sort_order')->paginate(20);

        return view('admin.bank-accounts.index', compact('banks'));
    }

    public function store(BankAccountRequest $request): RedirectResponse
    {
        $bank = BankAccount::query()->create($this->payload($request));
        $this->audit->record('bank_account.created', $bank, null, $bank->only(['bank_name', 'is_active']));

        return back()->with('success', 'Rekening bank ditambahkan.');
    }

    public function update(BankAccountRequest $request, BankAccount $bankAccount): RedirectResponse
    {
        $old = $bankAccount->only(['bank_name', 'account_number', 'is_active']);
        $bankAccount->update($this->payload($request));
        $this->audit->record('bank_account.updated', $bankAccount, $old, $bankAccount->only(['bank_name', 'account_number', 'is_active']));

        return back()->with('success', 'Rekening bank diperbarui.');
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->delete();
        $this->audit->record('bank_account.deleted', $bankAccount, ['bank_name' => $bankAccount->bank_name], null);

        return back()->with('success', 'Rekening bank dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(BankAccountRequest $request): array
    {
        return [
            'bank_name' => $request->string('bank_name')->trim()->value(),
            'account_number' => $request->string('account_number')->trim()->value(),
            'account_holder' => $request->string('account_holder')->trim()->value(),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];
    }
}
