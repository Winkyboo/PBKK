<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$startDate, $endDate, $storeId, $status, $orders] = $this->queryReport($request);

        $nonCancelled = $orders->where('status', '!=', Order::STATUS_CANCELLED);
        $summary = [
            'total_orders' => $orders->count(),
            'gmv' => (float) $nonCancelled->sum('total_amount'),
            'completed_revenue' => (float) $orders->where('status', Order::STATUS_COMPLETED)->sum('total_amount'),
            'total_shipping' => (float) $nonCancelled->sum('shipping_cost'),
            'total_discount' => (float) $nonCancelled->sum('discount_amount'),
            'total_units' => (int) $nonCancelled->sum(fn ($o) => $o->items->sum('quantity')),
        ];

        $storePerformance = $nonCancelled->groupBy('store_id')->map(function ($group) {
            $store = $group->first()->store;
            return [
                'store_name' => $store->name ?? '-',
                'city' => $store->city ?? '-',
                'orders_count' => $group->count(),
                'revenue' => (float) $group->sum('total_amount'),
            ];
        })->sortByDesc('revenue')->values();

        $topProducts = OrderItem::select(
            'product_name',
            DB::raw('SUM(quantity) as qty_sold'),
            DB::raw('SUM(subtotal) as revenue')
        )
            ->whereHas('order', function ($q) use ($startDate, $endDate, $storeId) {
                $q->where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);
                if ($storeId) {
                    $q->where('store_id', $storeId);
                }
            })
            ->groupBy('product_name')
            ->orderByDesc('qty_sold')
            ->take(8)
            ->get();

        $stores = Store::orderBy('name')->get();

        return view('admin.reports', compact(
            'orders',
            'summary',
            'storePerformance',
            'topProducts',
            'stores',
            'startDate',
            'endDate',
            'storeId',
            'status'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate, , , $orders] = $this->queryReport($request);
        $filename = "laporan-platform-folkshop-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Toko', 'Pembeli', 'Kota', 'Subtotal', 'Ongkir', 'Diskon', 'Total', 'Metode Bayar', 'Status Pesanan']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->store->name ?? '-',
                    $order->shipping_recipient,
                    $order->shipping_city,
                    (float) $order->subtotal,
                    (float) $order->shipping_cost,
                    (float) $order->discount_amount,
                    (float) $order->total_amount,
                    $order->payment?->methodLabel() ?? '-',
                    $order->statusLabel(),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function queryReport(Request $request): array
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $storeId = $request->input('store_id', '');
        $status = $request->input('status', '');

        $query = Order::with(['user', 'store', 'items', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest();

        if ($storeId !== '') {
            $query->where('store_id', $storeId);
        }

        if ($status !== '' && array_key_exists($status, Order::statusOptions())) {
            $query->where('status', $status);
        }

        return [$startDate, $endDate, $storeId, $status, $query->get()];
    }
}
