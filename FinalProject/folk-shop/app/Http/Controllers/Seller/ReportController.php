<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        [$startDate, $endDate, $status, $orders] = $this->queryReport($request, $store->id);

        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => (float) $orders->where('status', '!=', Order::STATUS_CANCELLED)->sum('total_amount'),
            'completed_revenue' => (float) $orders->where('status', Order::STATUS_COMPLETED)->sum('total_amount'),
            'total_items' => (int) $orders->sum(fn ($o) => $o->items->sum('quantity')),
        ];

        $topProducts = OrderItem::select(
            'product_name',
            DB::raw('SUM(quantity) as qty_sold'),
            DB::raw('SUM(subtotal) as revenue')
        )
            ->whereHas('order', function ($q) use ($store, $startDate, $endDate) {
                $q->where('store_id', $store->id)
                    ->where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('product_name')
            ->orderByDesc('qty_sold')
            ->take(8)
            ->get();

        return view('seller.reports', compact('store', 'orders', 'summary', 'topProducts', 'startDate', 'endDate', 'status'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        [$startDate, $endDate, , $orders] = $this->queryReport($request, $store->id);
        $filename = "laporan-penjualan-{$store->slug}-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Pembeli', 'Kota Tujuan', 'Subtotal', 'Ongkir', 'Diskon', 'Total', 'Status', 'No. Resi']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->shipping_recipient,
                    $order->shipping_city,
                    (float) $order->subtotal,
                    (float) $order->shipping_cost,
                    (float) $order->discount_amount,
                    (float) $order->total_amount,
                    $order->statusLabel(),
                    $order->tracking_number ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function queryReport(Request $request, int $storeId): array
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $status = $request->input('status', '');

        $query = Order::with(['user', 'items', 'payment'])
            ->where('store_id', $storeId)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest();

        if ($status !== '' && array_key_exists($status, Order::statusOptions())) {
            $query->where('status', $status);
        }

        return [$startDate, $endDate, $status, $query->get()];
    }
}
