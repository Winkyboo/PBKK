<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\EventModel;

class BookingService
{
    private ActivityLogService $audit;

    public function __construct()
    {
        $this->audit = new ActivityLogService();
    }

    /**
     * Automatically expire overdue Pending bookings and release reserved stock atomically (PRD FR-034 & 8.4).
     */
    public function expireOverdueBookings(): int
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $overdue = $db->table('bookings')
            ->where('status', 'Pending')
            ->where('expired_at <', $now)
            ->get()
            ->getResultArray();

        $expiredCount = 0;

        foreach ($overdue as $booking) {
            $db->transStart();

            $lockSql = $db->DBDriver === 'SQLSRV'
                ? 'SELECT * FROM bookings WITH (UPDLOCK, ROWLOCK) WHERE id = ?'
                : 'SELECT * FROM bookings WHERE id = ? FOR UPDATE';
            $locked = $db->query($lockSql, [$booking['id']])->getRowArray();
            if (!$locked || $locked['status'] !== 'Pending') {
                $db->transRollback();
                continue;
            }

            $items = $db->table('booking_items')->where('booking_id', $locked['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $qty = (int) $item['quantity'];
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = CASE WHEN reserved_qty > ? THEN reserved_qty - ? ELSE 0 END WHERE id = ?',
                    [$qty, $qty, (int) $item['ticket_category_id']]
                );
            }

            $db->table('bookings')->where('id', $locked['id'])->update([
                'status'     => 'Expired',
                'updated_at' => $now,
            ]);
            $db->table('payments')
                ->where(['booking_id' => $locked['id'], 'payment_status' => 'Pending'])
                ->update(['payment_status' => 'Expired', 'updated_at' => $now]);

            $db->transComplete();

            if ($db->transStatus()) {
                $expiredCount++;
            }
        }

        return $expiredCount;
    }

    /**
     * Create booking with atomic row locking & stock reservation (PRD 4.4, 8.4, 11.1).
     */
    public function createBooking(
        int $userId,
        int $eventId,
        int $ticketCategoryId,
        int $quantity,
        array $attendees,
        float $discount = 0.0
    ): array {
        $this->expireOverdueBookings();

        if ($quantity < 1) {
            return ['ok' => false, 'message' => 'Jumlah tiket minimal 1'];
        }

        $event = (new EventModel())->where(['id' => $eventId, 'status' => 'published'])->first();
        if (!$event) {
            return ['ok' => false, 'message' => 'Acara tidak tersedia untuk pemesanan'];
        }

        $db = db_connect();
        $db->transStart();

        // Lock ticket category row to prevent overselling under concurrent bookings
        $tcLockSql = $db->DBDriver === 'SQLSRV'
            ? 'SELECT * FROM ticket_categories WITH (UPDLOCK, ROWLOCK) WHERE id = ? AND event_id = ? AND deleted_at IS NULL'
            : 'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND deleted_at IS NULL FOR UPDATE';
        $tc = $db->query($tcLockSql, [$ticketCategoryId, $eventId])->getRowArray();

        if (!$tc || $tc['status'] !== 'active') {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Kategori tiket sedang tidak aktif'];
        }

        $now = date('Y-m-d H:i:s');
        if (!empty($tc['sale_start']) && $now < $tc['sale_start']) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Periode penjualan tiket ini belum dimulai'];
        }
        if (!empty($tc['sale_end']) && $now > $tc['sale_end']) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Periode penjualan tiket ini telah berakhir'];
        }

        if ($quantity > (int) $tc['max_per_order']) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Maksimal pembelian untuk kategori ini adalah ' . $tc['max_per_order'] . ' tiket'];
        }

        $available = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
        if ($available < $quantity) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Stok tiket tidak mencukupi (tersisa ' . max(0, $available) . ' tiket)'];
        }

        // Reserve stock atomically
        $db->table('ticket_categories')
            ->where('id', $tc['id'])
            ->update([
                'reserved_qty' => (int) $tc['reserved_qty'] + $quantity,
                'updated_at'   => $now,
            ]);

        $unitPrice   = (float) $tc['price'];
        $subtotal    = $unitPrice * $quantity;
        $adminFee    = (float) (env('tiketin.adminFee') ?? 5000);
        $totalAmount = max(0, $subtotal + $adminFee - $discount);
        $expiryMin   = (int) (env('tiketin.bookingExpiryMinutes') ?? 15);
        $expiredAt   = date('Y-m-d H:i:s', strtotime('+' . $expiryMin . ' minutes'));
        $bookingCode = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $bookingModel = new BookingModel();
        $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => $userId,
            'event_id'     => $eventId,
            'booking_date' => $now,
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => $totalAmount,
            'status'       => 'Pending',
            'expired_at'   => $expiredAt,
        ]);
        $bookingId = (int) $bookingModel->getInsertID();

        (new BookingItemModel())->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $tc['id'],
            'quantity'           => $quantity,
            'unit_price'         => $unitPrice,
            'subtotal'           => $subtotal,
            'attendee_notes'     => json_encode($attendees),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['ok' => false, 'message' => 'Gagal membuat pemesanan, silakan coba kembali'];
        }

        $this->audit->log($userId, 'booking.create', 'Membuat booking ' . $bookingCode . ' (' . $quantity . 'x ' . $tc['ticket_name'] . ')');

        return [
            'ok'           => true,
            'booking_id'   => $bookingId,
            'booking_code' => $bookingCode,
            'total_amount' => $totalAmount,
            'expired_at'   => $expiredAt,
        ];
    }

    /**
     * Cancel a Pending booking and release reserved stock atomically.
     */
    public function cancelBooking(int $bookingId, int $actorId): array
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $db->transStart();
        $cancelLockSql = $db->DBDriver === 'SQLSRV'
            ? 'SELECT * FROM bookings WITH (UPDLOCK, ROWLOCK) WHERE id = ?'
            : 'SELECT * FROM bookings WHERE id = ? FOR UPDATE';
        $booking = $db->query($cancelLockSql, [$bookingId])->getRowArray();

        if (!$booking) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Booking tidak ditemukan'];
        }
        if ($booking['status'] !== 'Pending') {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Hanya booking berstatus Pending yang dapat dibatalkan'];
        }

        $items = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            $db->query(
                'UPDATE ticket_categories SET reserved_qty = CASE WHEN reserved_qty > ? THEN reserved_qty - ? ELSE 0 END WHERE id = ?',
                [$qty, $qty, (int) $item['ticket_category_id']]
            );
        }

        $db->table('bookings')->where('id', $bookingId)->update(['status' => 'Cancelled', 'updated_at' => $now]);
        $db->table('payments')
            ->where(['booking_id' => $bookingId, 'payment_status' => 'Pending'])
            ->update(['payment_status' => 'Failed', 'updated_at' => $now]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['ok' => false, 'message' => 'Gagal membatalkan booking'];
        }

        $this->audit->log($actorId, 'booking.cancel', 'Membatalkan booking ' . $booking['booking_code'] . ' dan melepas stok reservasi');

        return ['ok' => true, 'message' => 'Booking dibatalkan dan kuota tiket telah dilepas'];
    }
}
