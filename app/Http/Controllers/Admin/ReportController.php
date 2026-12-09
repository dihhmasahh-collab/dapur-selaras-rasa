<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to, $rows, $summary, $topProducts, $paymentBreakdown] = $this->data($request);

        return view('admin.reports.index', compact('from', 'to', 'rows', 'summary', 'topProducts', 'paymentBreakdown'));
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to, $rows] = $this->data($request);

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nomor Pesanan', 'Tanggal Acara', 'Pelanggan', 'Metode Bayar', 'Status', 'Total', 'Dibayar', 'Dibuat']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->order_number,
                    $row->event_date?->format('Y-m-d'),
                    $row->recipient_name,
                    $row->payment_method,
                    $row->status,
                    (float) $row->total_amount,
                    (float) $row->amount_paid,
                    $row->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'laporan-pesanan-' . $from . '-sd-' . $to . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{0:string,1:string,2:mixed,3:array<string,float|int>,4:mixed,5:mixed}
     */
    private function data(Request $request): array
    {
        $from = $request->date('from')?->toDateString() ?? now()->startOfMonth()->toDateString();
        $to = $request->date('to')?->toDateString() ?? now()->toDateString();

        if ($to < $from) {
            [$from, $to] = [$to, $from];
        }

        $base = Order::query()->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);

        if ($request->filled('status')) {
            $base->where('status', $request->string('status')->toString());
        }

        $rows = (clone $base)->with('items')->latest()->limit(2000)->get();

        $summary = [
            'orders' => (clone $base)->count(),
            'completed' => (clone $base)->where('status', 'selesai')->count(),
            'cancelled' => (clone $base)->where('status', 'dibatalkan')->count(),
            'gross' => (float) (clone $base)->where('status', '!=', 'dibatalkan')->sum('total_amount'),
            'paid' => (float) (clone $base)->where('status', '!=', 'dibatalkan')->sum('amount_paid'),
        ];

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to)
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as qty, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $paymentBreakdown = Payment::query()
            ->where('status', 'verified')
            ->whereDate('verified_at', '>=', $from)
            ->whereDate('verified_at', '<=', $to)
            ->selectRaw('stage, COUNT(*) as total, SUM(amount) as amount')
            ->groupBy('stage')
            ->get();

        return [$from, $to, $rows, $summary, $topProducts, $paymentBreakdown];
    }
}
