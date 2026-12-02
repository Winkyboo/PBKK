<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Services\ActivityLogService;

class TicketController extends BaseController
{
    public function index()
    {
        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');

        $builder = (new TicketCategoryModel())
            ->select('ticket_categories.*, events.event_name, events.event_date')
            ->join('events', 'events.id = ticket_categories.event_id')
            ->orderBy('events.event_date', 'ASC');

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        }

        $tickets = $builder->findAll();
        $events  = (new EventModel())->getManagedEvents($role, $userId);

        return view('admin/tickets/index', [
            'title'   => 'Kategori Tiket & Kuota — TIKETIN',
            'tickets' => $tickets,
            'events'  => $events,
            'event'   => null,
        ]);
    }

    public function byEvent(int $eventId)
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan wewenang Anda');
        }

        $tickets = (new TicketCategoryModel())->getByEvent($eventId);

        return view('admin/tickets/index', [
            'title'   => 'Kategori Tiket: ' . $event['event_name'] . ' — TIKETIN',
            'tickets' => $tickets,
            'events'  => [$event],
            'event'   => $event,
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id'      => 'required|is_natural_no_zero',
            'ticket_name'   => 'required|max_length[100]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'quota'         => 'required|is_natural_no_zero',
            'max_per_order' => 'required|is_natural_no_zero',
            'status'        => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventId = (int) $this->request->getPost('event_id');
        if (!$this->findAuthorizedEvent($eventId)) {
            return redirect()->back()->with('error', 'Tidak diizinkan menambah tiket pada acara tersebut');
        }

        $saleStart = $this->request->getPost('sale_start') ? str_replace('T', ' ', (string) $this->request->getPost('sale_start')) : null;
        $saleEnd   = $this->request->getPost('sale_end') ? str_replace('T', ' ', (string) $this->request->getPost('sale_end')) : null;

        (new TicketCategoryModel())->insert([
            'event_id'      => $eventId,
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $saleStart,
            'sale_end'      => $saleEnd,
            'status'        => $this->request->getPost('status'),
        ]);

        (new ActivityLogService())->log((int) session()->get('user_id'), 'ticket.create', 'Menambah kategori tiket ' . $this->request->getPost('ticket_name'));

        return redirect()->back()->with('success', 'Kategori tiket berhasil ditambahkan');
    }

    public function update(int $id)
    {
        $model  = new TicketCategoryModel();
        $ticket = $model->find($id);
        if (!$ticket || !$this->findAuthorizedEvent((int) $ticket['event_id'])) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan');
        }

        $newQuota = (int) $this->request->getPost('quota');
        $minQuota = (int) $ticket['sold_qty'] + (int) $ticket['reserved_qty'];
        if ($newQuota < $minQuota) {
            return redirect()->back()->with('error', 'Kuota tidak boleh lebih kecil dari jumlah terjual + reservasi (' . $minQuota . ')');
        }

        $saleStart = $this->request->getPost('sale_start') ? str_replace('T', ' ', (string) $this->request->getPost('sale_start')) : null;
        $saleEnd   = $this->request->getPost('sale_end') ? str_replace('T', ' ', (string) $this->request->getPost('sale_end')) : null;

        $model->update($id, [
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => $newQuota,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $saleStart,
            'sale_end'      => $saleEnd,
            'status'        => $this->request->getPost('status'),
        ]);

        (new ActivityLogService())->log((int) session()->get('user_id'), 'ticket.update', 'Memperbarui kategori tiket #' . $id);

        return redirect()->back()->with('success', 'Kategori tiket berhasil diperbarui');
    }

    public function delete(int $id)
    {
        $model  = new TicketCategoryModel();
        $ticket = $model->find($id);
        if (!$ticket || !$this->findAuthorizedEvent((int) $ticket['event_id'])) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan');
        }

        $model->delete($id);
        return redirect()->back()->with('success', 'Kategori tiket berhasil dihapus');
    }

    private function findAuthorizedEvent(int $eventId): ?array
    {
        $event = (new EventModel())->find($eventId);
        if (!$event) {
            return null;
        }
        if (session()->get('user_role') === 'event_organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            return null;
        }
        return $event;
    }
}
