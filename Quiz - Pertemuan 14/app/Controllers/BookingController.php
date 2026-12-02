<?php

namespace App\Controllers;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\PaymentModel;
use App\Models\TicketCategoryModel;
use App\Services\BookingService;

class BookingController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();
        $bookings = (new BookingModel())->getCustomerBookings((int) session()->get('user_id'));

        return view('customer/bookings/index', [
            'title'    => 'Riwayat Pemesanan — TIKETIN',
            'bookings' => $bookings,
        ]);
    }

    public function create(string $slug)
    {
        (new BookingService())->expireOverdueBookings();

        $event = (new EventModel())->findBySlugWithMeta($slug);
        if (!$event || $event['status'] !== 'published') {
            return redirect()->to('/events')->with('error', 'Acara tidak tersedia');
        }

        $tickets     = (new TicketCategoryModel())->getByEvent((int) $event['id'], true);
        $preselected = (int) ($this->request->getGet('ticket_id') ?? ($tickets[0]['id'] ?? 0));

        return view('customer/bookings/create', [
            'title'       => 'Checkout: ' . $event['event_name'] . ' — TIKETIN',
            'event'       => $event,
            'tickets'     => $tickets,
            'preselected' => $preselected,
            'adminFee'    => (float) (env('tiketin.adminFee') ?? 5000),
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id'           => 'required|is_natural_no_zero',
            'ticket_category_id' => 'required|is_natural_no_zero',
            'quantity'           => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $names     = (array) $this->request->getPost('attendee_name');
        $emails    = (array) $this->request->getPost('attendee_email');
        $quantity  = (int) $this->request->getPost('quantity');
        $attendees = [];

        for ($i = 0; $i < $quantity; $i++) {
            $n = trim((string) ($names[$i] ?? session()->get('user_name')));
            $e = trim((string) ($emails[$i] ?? session()->get('user_email')));
            $attendees[] = [$n ?: (string) session()->get('user_name'), $e ?: (string) session()->get('user_email')];
        }

        $result = (new BookingService())->createBooking(
            (int) session()->get('user_id'),
            (int) $this->request->getPost('event_id'),
            (int) $this->request->getPost('ticket_category_id'),
            $quantity,
            $attendees
        );

        if (!$result['ok']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        return redirect()->to('/customer/bookings/' . $result['booking_code'])
            ->with('success', 'Booking ' . $result['booking_code'] . ' berhasil dibuat, selesaikan pembayaran sebelum batas waktu berakhir');
    }

    public function show(string $code)
    {
        (new BookingService())->expireOverdueBookings();

        $booking = (new BookingModel())->findDetailedByCode($code);
        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan');
        }

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $booking['user_id'] !== $userId) {
            return redirect()->to('/customer/bookings')->with('error', 'Anda tidak memiliki akses ke booking ini');
        }

        $items    = (new BookingItemModel())->getByBooking((int) $booking['id']);
        $payments = (new PaymentModel())->where('booking_id', $booking['id'])->orderBy('created_at', 'DESC')->findAll();
        $tickets  = (new ETicketModel())
            ->select('e_tickets.*, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('booking_items.booking_id', $booking['id'])
            ->findAll();

        return view('customer/bookings/show', [
            'title'    => 'Detail Booking ' . $booking['booking_code'] . ' — TIKETIN',
            'booking'  => $booking,
            'items'    => $items,
            'payments' => $payments,
            'tickets'  => $tickets,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = (new BookingModel())->where('booking_code', $code)->first();
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan');
        }

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $booking['user_id'] !== $userId) {
            return redirect()->to('/customer/bookings')->with('error', 'Akses ditolak');
        }

        $res = (new BookingService())->cancelBooking((int) $booking['id'], $userId);
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    // --- Management Portal ---

    public function adminIndex()
    {
        $expiredCount = (new BookingService())->expireOverdueBookings();
        $role         = (string) session()->get('user_role');
        $userId       = (int) session()->get('user_id');
        $status       = $this->request->getGet('status') ?: null;

        $bookings = (new BookingModel())->getManagedBookings($role, $userId, $status);

        return view('admin/bookings/index', [
            'title'        => 'Data Pemesanan — TIKETIN',
            'bookings'     => $bookings,
            'activeStatus' => $status,
            'expiredCount' => $expiredCount,
        ]);
    }
}
