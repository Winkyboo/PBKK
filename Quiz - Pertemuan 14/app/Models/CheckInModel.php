<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table         = 'check_ins';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['e_ticket_id', 'officer_id', 'checkin_time', 'status', 'notes'];

    public function getRecentHistory(string $role, int $userId, ?int $eventId = null, int $limit = 50): array
    {
        $builder = $this->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, ticket_categories.ticket_name, events.event_name, users.name AS officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = check_ins.officer_id')
            ->orderBy('check_ins.checkin_time', 'DESC')
            ->limit($limit);

        if ($eventId) {
            $builder->where('events.id', $eventId);
        }

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        } elseif ($role === 'ticket_officer') {
            $builder->join('event_officers', 'event_officers.event_id = events.id')
                ->where('event_officers.officer_id', $userId);
        }

        return $builder->findAll();
    }
}
