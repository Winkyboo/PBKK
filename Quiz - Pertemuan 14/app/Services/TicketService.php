<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\EventOfficerModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class TicketService
{
    private QRCodeService $qrService;
    private ActivityLogService $audit;

    public function __construct()
    {
        $this->qrService = new QRCodeService();
        $this->audit     = new ActivityLogService();
    }

    /**
     * Issue unique e-tickets (1 per quantity) for a Paid booking (idempotent).
     */
    public function issueTicketsForBooking(int $bookingId): array
    {
        $bookingModel = new BookingModel();
        $itemModel    = new BookingItemModel();
        $ticketModel  = new ETicketModel();

        $booking = $bookingModel->select('bookings.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = bookings.user_id')
            ->where('bookings.id', $bookingId)
            ->first();

        if (!$booking || $booking['status'] !== 'Paid') {
            return [];
        }

        $items  = $itemModel->where('booking_id', $bookingId)->findAll();
        $issued = [];

        foreach ($items as $item) {
            $existingCount = $ticketModel->where('booking_item_id', $item['id'])->countAllResults();
            if ($existingCount >= (int) $item['quantity']) {
                continue;
            }

            $attendees = [];
            if (!empty($item['attendee_notes'])) {
                $decoded = json_decode($item['attendee_notes'], true);
                if (is_array($decoded)) {
                    $attendees = $decoded;
                }
            }

            for ($i = $existingCount; $i < (int) $item['quantity']; $i++) {
                $attName  = $attendees[$i][0] ?? ($booking['customer_name'] . ($item['quantity'] > 1 ? ' #' . ($i + 1) : ''));
                $attEmail = $attendees[$i][1] ?? $booking['customer_email'];

                $ticketCode = 'ETK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $qrToken    = bin2hex(random_bytes(24));

                $data = [
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $attName,
                    'attendee_email'  => $attEmail,
                    'qr_token'        => $qrToken,
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ];
                $ticketModel->insert($data);
                $data['id'] = (int) $ticketModel->getInsertID();
                $issued[]   = $data;
            }
        }

        return $issued;
    }

    /**
     * Atomic QR Code / Ticket Code validation and check-in (PRD 4.7 & 11.4).
     */
    public function validateAndCheckIn(string $tokenOrCode, int $officerId, string $role, ?int $selectedEventId = null): array
    {
        $input = trim($tokenOrCode);
        if ($input === '') {
            return ['ok' => false, 'code' => 'empty', 'message' => 'Kode tiket atau token QR wajib diisi'];
        }

        $db = db_connect();
        $db->transStart();

        // Lock matching ticket row to prevent concurrent double check-in
        if ($db->DBDriver === 'SQLSRV') {
            $sql = 'SELECT et.*, bi.booking_id, bi.ticket_category_id, tc.ticket_name,
                           b.booking_code, b.status AS booking_status, b.event_id,
                           e.event_name, e.organizer_id, e.event_date, e.venue
                    FROM e_tickets et WITH (UPDLOCK, ROWLOCK)
                    JOIN booking_items bi ON bi.id = et.booking_item_id
                    JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
                    JOIN bookings b ON b.id = bi.booking_id
                    JOIN events e ON e.id = b.event_id
                    WHERE et.qr_token = ? OR et.ticket_code = ?';
        } else {
            $sql = 'SELECT et.*, bi.booking_id, bi.ticket_category_id, tc.ticket_name,
                           b.booking_code, b.status AS booking_status, b.event_id,
                           e.event_name, e.organizer_id, e.event_date, e.venue
                    FROM e_tickets et
                    JOIN booking_items bi ON bi.id = et.booking_item_id
                    JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
                    JOIN bookings b ON b.id = bi.booking_id
                    JOIN events e ON e.id = b.event_id
                    WHERE et.qr_token = ? OR et.ticket_code = ?
                    FOR UPDATE';
        }
        $row = $db->query($sql, [$input, $input])->getRowArray();

        if (!$row) {
            $db->transRollback();
            return ['ok' => false, 'code' => 'not_found', 'message' => 'Tiket tidak ditemukan atau kode QR tidak sah'];
        }

        // Verify selected event match if officer picked a specific event
        if ($selectedEventId && (int) $row['event_id'] !== $selectedEventId) {
            $db->transRollback();
            return [
                'ok'      => false,
                'code'    => 'wrong_event',
                'message' => 'Tiket ini terdaftar untuk acara lain: ' . $row['event_name'],
                'ticket'  => $row,
            ];
        }

        // Authorization scope check (PRD Section 3)
        if ($role === 'event_organizer' && (int) $row['organizer_id'] !== $officerId) {
            $db->transRollback();
            return ['ok' => false, 'code' => 'forbidden', 'message' => 'Anda tidak memiliki wewenang untuk acara ini'];
        }
        if ($role === 'ticket_officer') {
            $assigned = (new EventOfficerModel())->isOfficerAssigned((int) $row['event_id'], $officerId);
            if (!$assigned) {
                $db->transRollback();
                return ['ok' => false, 'code' => 'forbidden', 'message' => 'Anda tidak ditugaskan sebagai petugas pada acara ini'];
            }
        }

        $now          = date('Y-m-d H:i:s');
        $checkInModel = new CheckInModel();

        // Verify payment status
        if ($row['booking_status'] !== 'Paid') {
            $checkInModel->insert([
                'e_ticket_id'  => $row['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected',
                'notes'        => 'Pembayaran belum terverifikasi (' . $row['booking_status'] . ')',
            ]);
            $db->transComplete();
            return [
                'ok'      => false,
                'code'    => 'unpaid',
                'message' => 'Pembayaran tiket belum terverifikasi',
                'ticket'  => $row,
            ];
        }

        // Reject already used ticket
        if ($row['status'] === 'Used') {
            $prev = $db->table('check_ins')
                ->where(['e_ticket_id' => $row['id'], 'status' => 'success'])
                ->orderBy('checkin_time', 'DESC')
                ->get()
                ->getRowArray();

            $checkInModel->insert([
                'e_ticket_id'  => $row['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected',
                'notes'        => 'Percobaan pemindaian ulang tiket yang sudah digunakan',
            ]);
            $db->transComplete();
            return [
                'ok'         => false,
                'code'       => 'already_used',
                'message'    => 'Tiket sudah digunakan sebelumnya' . ($prev ? ' pada ' . date('d M Y H:i', strtotime($prev['checkin_time'])) : ''),
                'ticket'     => $row,
                'checked_at' => $prev['checkin_time'] ?? null,
            ];
        }

        // Reject cancelled ticket
        if ($row['status'] !== 'Valid') {
            $checkInModel->insert([
                'e_ticket_id'  => $row['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected',
                'notes'        => 'Status tiket dibatalkan',
            ]);
            $db->transComplete();
            return [
                'ok'      => false,
                'code'    => 'cancelled',
                'message' => 'Tiket telah dibatalkan dan tidak berlaku',
                'ticket'  => $row,
            ];
        }

        // Atomic status update: Valid -> Used
        $db->table('e_tickets')->where('id', $row['id'])->update(['status' => 'Used']);
        $checkInModel->insert([
            'e_ticket_id'  => $row['id'],
            'officer_id'   => $officerId,
            'checkin_time' => $now,
            'status'       => 'success',
            'notes'        => 'Check-in valid berhasil dicatat',
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['ok' => false, 'code' => 'db_error', 'message' => 'Gagal memproses check-in, silakan coba lagi'];
        }

        $this->audit->log($officerId, 'checkin.success', 'Check-in berhasil untuk tiket ' . $row['ticket_code'] . ' (' . $row['attendee_name'] . ')');

        $row['status']       = 'Used';
        $row['checkin_time'] = $now;

        return [
            'ok'      => true,
            'code'    => 'valid',
            'message' => 'Check-in berhasil diverifikasi',
            'ticket'  => $row,
        ];
    }

    /**
     * Render printable PDF for a single e-ticket using Dompdf.
     */
    public function renderTicketPdf(array $ticket): string
    {
        $qrDataUri = $this->qrService->generateSvgDataUri($ticket['qr_token']);
        $html      = view('pdf/eticket', [
            'ticket'    => $ticket,
            'qrDataUri' => $qrDataUri,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
