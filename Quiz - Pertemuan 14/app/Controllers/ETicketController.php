<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Services\QRCodeService;
use App\Services\TicketService;

class ETicketController extends BaseController
{
    public function index()
    {
        $userId    = (int) session()->get('user_id');
        $tickets   = (new ETicketModel())->getByCustomer($userId);
        $qrService = new QRCodeService();

        foreach ($tickets as &$t) {
            $t['qr_data_uri'] = $qrService->generateSvgDataUri($t['qr_token']);
        }

        return view('customer/tickets/index', [
            'title'   => 'Tiket Saya — TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function show(string $code)
    {
        $ticket = (new ETicketModel())->findDetailedByCode($code);
        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan');
        }

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $ticket['user_id'] !== $userId) {
            return redirect()->to('/customer/tickets')->with('error', 'Anda tidak memiliki akses ke e-ticket ini');
        }

        $qrDataUri = (new QRCodeService())->generateSvgDataUri($ticket['qr_token']);

        return view('customer/tickets/show', [
            'title'     => 'E-Ticket ' . $ticket['ticket_code'] . ' — TIKETIN',
            'ticket'    => $ticket,
            'qrDataUri' => $qrDataUri,
        ]);
    }

    public function pdf(string $code)
    {
        $ticket = (new ETicketModel())->findDetailedByCode($code);
        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan');
        }

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $ticket['user_id'] !== $userId) {
            return redirect()->to('/customer/tickets')->with('error', 'Akses ditolak');
        }

        $pdfBytes = (new TicketService())->renderTicketPdf($ticket);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-' . $ticket['ticket_code'] . '.pdf"')
            ->setBody($pdfBytes);
    }

    // --- Management Portal ---

    public function adminIndex()
    {
        $role    = (string) session()->get('user_role');
        $userId  = (int) session()->get('user_id');
        $tickets = (new ETicketModel())->getManagedTickets($role, $userId);

        return view('admin/tickets_issued/index', [
            'title'   => 'E-Tickets Terbit — TIKETIN',
            'tickets' => $tickets,
        ]);
    }
}
