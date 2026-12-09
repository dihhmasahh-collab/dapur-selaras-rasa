<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $faqs = Faq::query()->orderBy('sort_order')->paginate(20);

        return view('admin.faqs.index', compact('faqs'));
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        $faq = Faq::query()->create($this->payload($request));
        $this->audit->record('faq.created', $faq, null, $faq->only(['question', 'is_published']));

        return back()->with('success', 'FAQ ditambahkan.');
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $old = $faq->only(['question', 'is_published']);
        $faq->update($this->payload($request));
        $this->audit->record('faq.updated', $faq, $old, $faq->only(['question', 'is_published']));

        return back()->with('success', 'FAQ diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        $this->audit->record('faq.deleted', $faq, ['question' => $faq->question], null);

        return back()->with('success', 'FAQ dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(FaqRequest $request): array
    {
        return [
            'question' => $request->string('question')->trim()->value(),
            'answer' => $request->string('answer')->trim()->value(),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
