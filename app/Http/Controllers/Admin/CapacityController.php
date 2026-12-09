<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CapacityRequest;
use App\Models\Category;
use App\Models\DailyCapacity;
use App\Services\AuditLogService;
use App\Services\CapacityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CapacityController extends Controller
{
    public function __construct(
        private readonly CapacityService $capacity,
        private readonly AuditLogService $audit
    ) {
    }

    public function index(Request $request): View
    {
        $date = $request->date('date')?->toDateString() ?? now()->toDateString();
        $categories = Category::query()->orderBy('sort_order')->get();

        $capacities = DailyCapacity::query()
            ->whereDate('date', $date)
            ->with('category')
            ->orderBy('category_id')
            ->get()
            ->keyBy('category_id');

        $snapshots = $categories->mapWithKeys(fn (Category $category) => [
            $category->id => $this->capacity->snapshot($category->id, $date),
        ]);

        return view('admin.capacities.index', compact('date', 'categories', 'capacities', 'snapshots'));
    }

    public function store(CapacityRequest $request): RedirectResponse
    {
        $capacity = DailyCapacity::query()->create([
            'date' => $request->date('date')->toDateString(),
            'category_id' => (int) $request->input('category_id'),
            'capacity_max' => $request->input('capacity_max'),
            'reserved_units' => 0,
        ]);

        $this->audit->record('capacity.created', $capacity, null, $capacity->only(['date', 'category_id', 'capacity_max']));

        return back()->with('success', 'Kapasitas harian dibuat.');
    }

    public function update(CapacityRequest $request, DailyCapacity $capacity): RedirectResponse
    {
        $old = $capacity->only(['capacity_max', 'reserved_units']);
        $capacity->update([
            'date' => $request->date('date')->toDateString(),
            'category_id' => (int) $request->input('category_id'),
            'capacity_max' => $request->input('capacity_max'),
        ]);

        $this->audit->record('capacity.updated', $capacity, $old, $capacity->only(['capacity_max', 'reserved_units']));

        return back()->with('success', 'Kapasitas diperbarui.');
    }

    public function destroy(DailyCapacity $capacity): RedirectResponse
    {
        if ($capacity->reserved_units > 0) {
            return back()->with('error', 'Kapasitas sudah terpakai. Tidak dapat dihapus.');
        }

        $capacity->delete();
        $this->audit->record('capacity.deleted', $capacity, $capacity->only(['date', 'category_id']), null);

        return back()->with('success', 'Kapasitas dihapus.');
    }

    public function recalculate(Request $request): RedirectResponse
    {
        $validated = $request->validate(['date' => ['required', 'date']]);
        $affected = $this->capacity->recalculate($validated['date']);

        return back()->with('success', "Kapasitas direkonsiliasi untuk {$affected} kategori.");
    }
}
