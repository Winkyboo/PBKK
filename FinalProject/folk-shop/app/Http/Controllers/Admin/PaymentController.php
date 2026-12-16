<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', '');

        $query = Payment::with(['order.user', 'order.store', 'verifier'])->latest();
        if ($status !== '') {
            $query->where('status', $status);
        }

        $payments = $query->paginate(12)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function approve(Request $request, Payment $payment, OrderService $orderService): RedirectResponse
    {
        try {
            $orderService->markOrderPaid(
                $payment->order,
                $request->user(),
                'Bukti pembayaran disetujui oleh Administrator.'
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pembayaran {$payment->payment_code} disetujui! Pesanan {$payment->order->order_code} kini Diproses penjual.");
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $reason = trim((string) $request->input('notes', 'Bukti transfer tidak valid atau nominal tidak sesuai.'));

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'notes' => $reason ?: 'Bukti pembayaran ditolak oleh Administrator.',
        ]);

        return back()->with('success', "Pembayaran {$payment->payment_code} ditolak. Pembeli dapat mengunggah bukti ulang.");
    }
}
