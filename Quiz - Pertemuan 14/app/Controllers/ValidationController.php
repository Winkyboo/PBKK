<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\EventModel;
use App\Services\TicketService;

class ValidationController extends BaseController
{
    public function index()
    {
        $role    = (string) session()->get('user_role');
        $userId  = (int) session()->get('user_id');
        $eventId = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $events  = (new EventModel())->getManagedEvents($role, $userId);
        $history = (new CheckInModel())->getRecentHistory($role, $userId, $eventId, 30);

        return view('admin/checkin/index', [
            'title'         => 'Validasi QR & Check-in — TIKETIN',
            'events'        => $events,
            'selectedEvent' => $eventId,
            'history'       => $history,
        ]);
    }

    public function scan()
    {
        $tokenOrCode = trim((string) ($this->request->getPost('qr_token') ?? $this->request->getJSON(true)['qr_token'] ?? ''));
        $eventIdRaw  = $this->request->getPost('event_id') ?? ($this->request->getJSON(true)['event_id'] ?? null);
        $eventId     = $eventIdRaw ? (int) $eventIdRaw : null;

        $result = (new TicketService())->validateAndCheckIn(
            $tokenOrCode,
            (int) session()->get('user_id'),
            (string) session()->get('user_role'),
            $eventId
        );

        if ($this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setJSON($result);
        }

        return redirect()->back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
