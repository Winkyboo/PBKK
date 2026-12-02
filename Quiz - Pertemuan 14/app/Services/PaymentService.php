<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;

class PaymentService
{
    private TicketService $ticketService;
    private BookingService $bookingService;
    private ActivityLogService $audit;

    public function __construct()
    {
        $this->ticketService  = new TicketService();
        $this->bookingService = new BookingService();
        $this->audit          = new ActivityLogService();
    }

    public function getWebhookSecret(): string
    {
        return (string) (env('tiketin.webhookSecret') ?? 'tiketin-dev-webhook-secret-2026');
    }

    public function computeSignature(string $rawPayload): string
    {
        return hash_hmac('sha256', $rawPayload, $this->getWebhookSecret());
    }

    /**
     * Initiate a payment attempt for a Pending booking.
     */
    public function createPayment(int $bookingId, string $method, int $userId): array
    {
        $this->bookingService->expireOverdueBookings();

        $booking = (new BookingModel())->find($bookingId);
        if (!$booking) {
            return ['ok' => false, 'message' => 'Booking tidak ditemukan'];
        }
        if ($booking['status'] !== 'Pending') {
            return ['ok' => false, 'message' => 'Booking tidak dalam status menunggu pembayaran (' . $booking['status'] . ')'];
        }

        $paymentModel = new PaymentModel();
        $reference    = 'PAY-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $paymentModel->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'Pending',
        ]);
        $paymentId = (int) $paymentModel->getInsertID();

        $this->audit->log($userId, 'payment.create', 'Membuat transaksi pembayaran ' . $reference . ' via ' . $method);

        return [
            'ok'                => true,
            'payment_id'        => $paymentId,
            'payment_reference' => $reference,
            'amount'            => (float) $booking['total_amount'],
            'payment_method'    => $method,
        ];
    }

    /**
     * Process verified gateway webhook callback (PRD 4.5 & 11.5: signature, amount match, idempotency, atomic stock shift).
     */
    public function handleWebhookCallback(string $rawPayload, string $providedSignature): array
    {
        $expectedSig    = $this->computeSignature($rawPayload);
        $signatureValid = hash_equals($expectedSig, $providedSignature);

        $data = json_decode($rawPayload, true);
        if (!is_array($data)) {
            return ['ok' => false, 'http_status' => 400, 'message' => 'Payload JSON tidak valid'];
        }

        $reference      = (string) ($data['payment_reference'] ?? '');
        $gatewayEventId = (string) ($data['gateway_event_id'] ?? ('GW-' . hash('sha256', $rawPayload)));
        $incomingStatus = (string) ($data['status'] ?? '');
        $incomingAmount = (float) ($data['amount'] ?? 0);

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('payment_reference', $reference)->first();
        if (!$payment) {
            return ['ok' => false, 'http_status' => 404, 'message' => 'Referensi pembayaran tidak ditemukan'];
        }

        $logModel = new PaymentLogModel();

        // Idempotency check: already processed gateway_event_id
        $existingLog = $logModel->where('gateway_event_id', $gatewayEventId)->first();
        if ($existingLog) {
            return ['ok' => true, 'http_status' => 200, 'message' => 'Callback sudah pernah diproses (idempotent)'];
        }

        // Log every callback for audit trail
        $logModel->insert([
            'payment_id'       => $payment['id'],
            'gateway_event_id' => $gatewayEventId,
            'payload'          => $rawPayload,
            'signature_valid'  => $signatureValid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        if (!$signatureValid) {
            return ['ok' => false, 'http_status' => 401, 'message' => 'Signature webhook tidak sah'];
        }

        if (abs($incomingAmount - (float) $payment['amount']) > 0.01) {
            return ['ok' => false, 'http_status' => 422, 'message' => 'Nominal pembayaran tidak cocok dengan tagihan'];
        }

        if ($incomingStatus === 'Paid') {
            return $this->settlePaymentAtomic((int) $payment['id'], null, 'gateway_webhook');
        }

        if (in_array($incomingStatus, ['Failed', 'Expired'], true)) {
            $paymentModel->update($payment['id'], ['payment_status' => $incomingStatus]);
            return ['ok' => true, 'http_status' => 200, 'message' => 'Status pembayaran diperbarui menjadi ' . $incomingStatus];
        }

        return ['ok' => false, 'http_status' => 422, 'message' => 'Transisi status pembayaran tidak valid'];
    }

    /**
     * Manual verification by Admin/Organizer or Gateway Settlement in a single atomic transaction.
     */
    public function settlePaymentAtomic(int $paymentId, ?int $actorId = null, string $source = 'manual_verify'): array
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $db->transStart();

        $payLockSql = $db->DBDriver === 'SQLSRV'
            ? 'SELECT * FROM payments WITH (UPDLOCK, ROWLOCK) WHERE id = ?'
            : 'SELECT * FROM payments WHERE id = ? FOR UPDATE';
        $payment = $db->query($payLockSql, [$paymentId])->getRowArray();
        if (!$payment) {
            $db->transRollback();
            return ['ok' => false, 'http_status' => 404, 'message' => 'Data pembayaran tidak ditemukan'];
        }

        $bookLockSql = $db->DBDriver === 'SQLSRV'
            ? 'SELECT * FROM bookings WITH (UPDLOCK, ROWLOCK) WHERE id = ?'
            : 'SELECT * FROM bookings WHERE id = ? FOR UPDATE';
        $booking = $db->query($bookLockSql, [$payment['booking_id']])->getRowArray();
        if (!$booking) {
            $db->transRollback();
            return ['ok' => false, 'http_status' => 404, 'message' => 'Booking terkait tidak ditemukan'];
        }

        // Only one successful payment may settle a booking (PRD 8.3)
        if ($booking['status'] === 'Paid') {
            $db->transComplete();
            $this->ticketService->issueTicketsForBooking((int) $booking['id']);
            return ['ok' => true, 'http_status' => 200, 'message' => 'Booking sudah lunas sebelumnya'];
        }

        if ($booking['status'] !== 'Pending') {
            $db->transRollback();
            return ['ok' => false, 'http_status' => 409, 'message' => 'Booking tidak dapat diverifikasi karena berstatus ' . $booking['status']];
        }

        // Shift stock atomically: reserved_qty -> sold_qty
        $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            $db->query(
                'UPDATE ticket_categories
                 SET reserved_qty = CASE WHEN reserved_qty > ? THEN reserved_qty - ? ELSE 0 END,
                     sold_qty = sold_qty + ?,
                     updated_at = ?
                 WHERE id = ?',
                [$qty, $qty, $qty, $now, (int) $item['ticket_category_id']]
            );
        }

        $db->table('payments')->where('id', $paymentId)->update([
            'payment_status' => 'Paid',
            'paid_at'        => $now,
            'updated_at'     => $now,
        ]);

        // Mark other pending payment attempts on same booking as Expired
        $db->table('payments')
            ->where('booking_id', $booking['id'])
            ->where('id !=', $paymentId)
            ->where('payment_status', 'Pending')
            ->update(['payment_status' => 'Expired', 'updated_at' => $now]);

        $db->table('bookings')->where('id', $booking['id'])->update([
            'status'     => 'Paid',
            'updated_at' => $now,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['ok' => false, 'http_status' => 500, 'message' => 'Transaksi database gagal saat menyelesaikan pembayaran'];
        }

        // Issue e-tickets immediately
        $tickets = $this->ticketService->issueTicketsForBooking((int) $booking['id']);

        $this->audit->log(
            $actorId ?? (int) $booking['user_id'],
            'payment.paid',
            'Pembayaran ' . $payment['payment_reference'] . ' (' . $source . ') lunas, menerbitkan ' . count($tickets) . ' e-ticket'
        );

        return [
            'ok'           => true,
            'http_status'  => 200,
            'message'      => 'Pembayaran terverifikasi dan e-ticket berhasil diterbitkan',
            'booking_code' => $booking['booking_code'],
            'ticket_count' => count($tickets),
        ];
    }
}
