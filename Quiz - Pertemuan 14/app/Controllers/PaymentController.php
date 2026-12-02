<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;
use App\Services\BookingService;
use App\Services\PaymentService;

class PaymentController extends BaseController
{
    public function store()
    {
        $bookingId = (int) $this->request->getPost('booking_id');
        $method    = trim((string) $this->request->getPost('payment_method'));

        $booking = (new BookingModel())->find($bookingId);
        if (!$booking || ((int) $booking['user_id'] !== (int) session()->get('user_id') && session()->get('user_role') === 'customer')) {
            return redirect()->back()->with('error', 'Booking tidak valid');
        }

        $allowedMethods = ['QRIS', 'Virtual Account BCA', 'Virtual Account Mandiri', 'E-Wallet GoPay', 'E-Wallet OVO', 'Transfer Bank Manual'];
        if (!in_array($method, $allowedMethods, true)) {
            $method = 'QRIS';
        }

        $service = new PaymentService();
        $result  = $service->createPayment($bookingId, $method, (int) session()->get('user_id'));

        if (!$result['ok']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with('success', 'Instruksi pembayaran ' . $result['payment_reference'] . ' (' . $method . ') berhasil dibuat');
    }

    /**
     * Sandbox Payment Gateway Simulator: generates a signed webhook callback payload and settles via PaymentService::handleWebhookCallback().
     */
    public function simulatePay(string $reference)
    {
        $payment = (new PaymentModel())->where('payment_reference', $reference)->first();
        if (!$payment) {
            return redirect()->back()->with('error', 'Transaksi pembayaran tidak ditemukan');
        }

        $booking = (new BookingModel())->find((int) $payment['booking_id']);
        if (!$booking || ((int) $booking['user_id'] !== (int) session()->get('user_id') && session()->get('user_role') === 'customer')) {
            return redirect()->to('/customer/bookings')->with('error', 'Akses ditolak');
        }

        $service = new PaymentService();
        $payload = json_encode([
            'gateway_event_id'  => 'SANDBOX-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3))),
            'payment_reference' => $payment['payment_reference'],
            'status'            => 'Paid',
            'amount'            => (float) $payment['amount'],
            'method'            => $payment['payment_method'],
        ]);
        $signature = $service->computeSignature($payload);

        $res = $service->handleWebhookCallback($payload, $signature);

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    /**
     * Public Payment Gateway Webhook Endpoint (POST /webhooks/payment) — CSRF exempt, HMAC-SHA256 verified.
     */
    public function webhook()
    {
        $rawBody   = (string) $this->request->getBody();
        $signature = (string) ($this->request->getHeaderLine('X-Tiketin-Signature') ?: $this->request->getHeaderLine('X-Callback-Signature'));

        $result = (new PaymentService())->handleWebhookCallback($rawBody, $signature);

        return $this->response
            ->setStatusCode($result['http_status'] ?? 200)
            ->setJSON([
                'ok'      => $result['ok'],
                'message' => $result['message'],
            ]);
    }

    // --- Management Portal ---

    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $role     = (string) session()->get('user_role');
        $userId   = (int) session()->get('user_id');
        $payments = (new PaymentModel())->getManagedPayments($role, $userId);
        $logs     = (new PaymentLogModel())->orderBy('processed_at', 'DESC')->limit(20)->findAll();

        return view('admin/payments/index', [
            'title'    => 'Data Pembayaran — TIKETIN',
            'payments' => $payments,
            'logs'     => $logs,
        ]);
    }

    public function verify(int $paymentId)
    {
        $res = (new PaymentService())->settlePaymentAtomic($paymentId, (int) session()->get('user_id'), 'admin_manual_verify');
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
