<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'booking_item_id', 'ticket_code', 'attendee_name', 'attendee_email', 'qr_token', 'status', 'issued_at',
    ];

    public function getByCustomer(int $userId): array
    {
        return $this->select('e_tickets.*, booking_items.unit_price, ticket_categories.ticket_name, bookings.booking_code, bookings.status AS booking_status, events.event_name, events.slug, events.poster, events.event_date, events.start_time, events.end_time, events.venue, events.address')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.issued_at', 'DESC')
            ->findAll();
    }

    public function findDetailedByCode(string $ticketCode): ?array
    {
        return $this->select('e_tickets.*, booking_items.unit_price, ticket_categories.ticket_name, bookings.id AS booking_id, bookings.booking_code, bookings.user_id, bookings.status AS booking_status, bookings.event_id, events.event_name, events.event_date, events.start_time, events.end_time, events.venue, events.address, events.organizer_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('e_tickets.ticket_code', $ticketCode)
            ->first();
    }

    public function findDetailedByTokenOrCode(string $input): ?array
    {
        return $this->select('e_tickets.*, booking_items.unit_price, ticket_categories.ticket_name, bookings.id AS booking_id, bookings.booking_code, bookings.user_id, bookings.status AS booking_status, bookings.event_id, events.event_name, events.event_date, events.start_time, events.end_time, events.venue, events.organizer_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->groupStart()
                ->where('e_tickets.qr_token', $input)
                ->orWhere('e_tickets.ticket_code', $input)
            ->groupEnd()
            ->first();
    }

    public function getManagedTickets(string $role, int $userId): array
    {
        $builder = $this->select('e_tickets.*, ticket_categories.ticket_name, bookings.booking_code, bookings.status AS booking_status, events.event_name, events.event_date')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->orderBy('e_tickets.issued_at', 'DESC');

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        }

        return $builder->findAll();
    }
}
