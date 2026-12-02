<?php

namespace Tests\Unit;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\QRCodeService;
use App\Services\ReportService;
use App\Services\TicketService;
use CodeIgniter\Test\CIUnitTestCase;

final class TiketinFlowTest extends CIUnitTestCase
{
    public function testEndToEndBookingPaymentETicketAndQrValidation(): void
    {
        $customer = (new UserModel())->where('email', 'customer@tiketin.id')->first();
        $officer  = (new UserModel())->where('email', 'officer@tiketin.id')->first();
        $event    = (new EventModel())->where('slug', 'surabaya-web-architecture-summit-2026')->first();
        $tcModel  = new TicketCategoryModel();
        $tc       = $tcModel->where(['event_id' => $event['id'], 'ticket_name' => 'Early Bird'])->first();

        $this->assertNotEmpty($customer);
        $this->assertNotEmpty($event);
        $this->assertNotEmpty($tc);

        $beforeReserved = (int) $tc['reserved_qty'];
        $beforeSold     = (int) $tc['sold_qty'];

        // 1. Create booking & reserve stock atomically
        $bookingService = new BookingService();
        $bookingRes     = $bookingService->createBooking(
            (int) $customer['id'],
            (int) $event['id'],
            (int) $tc['id'],
            1,
            [['Unit Test Attendee', 'test@tiketin.id']]
        );
        $this->assertTrue($bookingRes['ok'], $bookingRes['message'] ?? '');

        $tcAfterReserve = $tcModel->find($tc['id']);
        $this->assertSame($beforeReserved + 1, (int) $tcAfterReserve['reserved_qty']);

        // 2. Initiate payment
        $paymentService = new PaymentService();
        $payRes         = $paymentService->createPayment((int) $bookingRes['booking_id'], 'QRIS', (int) $customer['id']);
        $this->assertTrue($payRes['ok']);

        // 3. Reject invalid webhook signature
        $payload = json_encode([
            'gateway_event_id'  => 'UNIT-GW-' . uniqid(),
            'payment_reference' => $payRes['payment_reference'],
            'status'            => 'Paid',
            'amount'            => (float) $payRes['amount'],
        ]);
        $badWebhook = $paymentService->handleWebhookCallback($payload, 'invalid-signature');
        $this->assertFalse($badWebhook['ok']);
        $this->assertSame(401, $badWebhook['http_status']);

        // 4. Accept valid HMAC webhook, shift stock reserved -> sold, issue e-ticket
        $validSig  = $paymentService->computeSignature($payload);
        $goodEvent = $paymentService->handleWebhookCallback(
            str_replace('UNIT-GW-', 'UNIT-GW-OK-', $payload),
            $paymentService->computeSignature(str_replace('UNIT-GW-', 'UNIT-GW-OK-', $payload))
        );
        $this->assertTrue($goodEvent['ok'], $goodEvent['message'] ?? '');

        $tcAfterPaid = $tcModel->find($tc['id']);
        $this->assertSame($beforeReserved, (int) $tcAfterPaid['reserved_qty']);
        $this->assertSame($beforeSold + 1, (int) $tcAfterPaid['sold_qty']);

        // 5. Verify idempotency on duplicate callback
        $dupEvent = $paymentService->handleWebhookCallback(
            str_replace('UNIT-GW-', 'UNIT-GW-OK-', $payload),
            $paymentService->computeSignature(str_replace('UNIT-GW-', 'UNIT-GW-OK-', $payload))
        );
        $this->assertTrue($dupEvent['ok']);
        $this->assertStringContainsString('idempotent', strtolower($dupEvent['message']));

        // 6. Verify e-ticket issued and QR SVG renders
        $ticket = (new ETicketModel())->where('attendee_email', 'test@tiketin.id')->orderBy('id', 'DESC')->first();
        $this->assertNotEmpty($ticket);
        $this->assertSame('Valid', $ticket['status']);

        $qrSvg = (new QRCodeService())->generateSvgDataUri($ticket['qr_token']);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $qrSvg);

        // 7. Verify PDF E-Ticket and Report PDF/Excel exports render valid payloads
        $ticketService  = new TicketService();
        $detailedTicket = (new ETicketModel())->findDetailedByCode($ticket['ticket_code']);
        $pdfBytes       = $ticketService->renderTicketPdf($detailedTicket);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);

        $reportService = new ReportService();
        $dataset       = $reportService->getReportDataset('sales', 'super_admin', 1);
        $this->assertStringStartsWith('%PDF-', $reportService->exportPdf($dataset, 'Unit Tester'));
        $this->assertStringContainsString('<Workbook', $reportService->exportExcel($dataset));

        // 8. First check-in succeeds, second check-in is rejected
        $firstScan     = $ticketService->validateAndCheckIn($ticket['qr_token'], (int) $officer['id'], 'ticket_officer', (int) $event['id']);
        $this->assertTrue($firstScan['ok'], $firstScan['message'] ?? '');

        $secondScan = $ticketService->validateAndCheckIn($ticket['qr_token'], (int) $officer['id'], 'ticket_officer', (int) $event['id']);
        $this->assertFalse($secondScan['ok']);
        $this->assertSame('already_used', $secondScan['code']);

        // Clean up test booking in child-first order (compatible with SQL Server NO ACTION FKs)
        $db = db_connect();
        $db->table('check_ins')->where('e_ticket_id', $ticket['id'])->delete();
        $db->table('e_tickets')->where('id', $ticket['id'])->delete();
        $db->table('booking_items')->where('booking_id', $bookingRes['booking_id'])->delete();
        $db->table('payment_logs')->where('payment_id', $payRes['payment_id'])->delete();
        $db->table('payments')->where('booking_id', $bookingRes['booking_id'])->delete();
        $db->table('bookings')->where('id', $bookingRes['booking_id'])->delete();
        $db->table('ticket_categories')->where('id', $tc['id'])->update([
            'reserved_qty' => $beforeReserved,
            'sold_qty'     => $beforeSold,
        ]);
    }
}
