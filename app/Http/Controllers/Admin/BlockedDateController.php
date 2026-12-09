<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlockedDateRequest;
use App\Models\BlockedDate;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlockedDateController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $blockedDates = BlockedDate::query()
            ->orderByDesc('date')
            ->paginate(20);

        return view('admin.blocked-dates.index', compact('blockedDates'));
    }

    public function store(BlockedDateRequest $request): RedirectResponse
    {
        $blocked = BlockedDate::query()->create([
            'date' => $request->date('date')->toDateString(),
            'is_closed' => $request->boolean('is_closed'),
            'note' => $request->input('note'),
        ]);

        $this->audit->record('blocked_date.created', $blocked, null, $blocked->only(['date', 'is_closed', 'note']));

        return back()->with('success', 'Tanggal libur ditambahkan.');
    }

    public function update(BlockedDateRequest $request, BlockedDate $blockedDate): RedirectResponse
    {
        $old = $blockedDate->only(['date', 'is_closed', 'note']);
        $blockedDate->update([
            'date' => $request->date('date')->toDateString(),
            'is_closed' => $request->boolean('is_closed'),
            'note' => $request->input('note'),
        ]);

        $this->audit->record('blocked_date.updated', $blockedDate, $old, $blockedDate->only(['date', 'is_closed', 'note']));

        return back()->with('success', 'Tanggal libur diperbarui.');
    }

    public function destroy(BlockedDate $blockedDate): RedirectResponse
    {
        $blockedDate->delete();
        $this->audit->record('blocked_date.deleted', $blockedDate, $blockedDate->only(['date']), null);

        return back()->with('success', 'Tanggal libur dihapus.');
    }
}
