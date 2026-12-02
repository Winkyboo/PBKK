<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'booking_date',
        'subtotal', 'admin_fee', 'discount', 'total_amount', 'status', 'expired_at',
    ];

    public function getCustomerBookings(int $userId): array
    {
        return $this->select('bookings.*, events.event_name, events.slug, events.event_date, events.start_time, events.venue, events.poster')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.booking_date', 'DESC')
            ->findAll();
    }

    public function findDetailedByCode(string $code): ?array
    {
        return $this->select('bookings.*, events.event_name, events.slug, events.event_date, events.start_time, events.end_time, events.venue, events.address, events.poster, users.name AS customer_name, users.email AS customer_email, users.phone AS customer_phone')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = bookings.user_id')
            ->where('bookings.booking_code', $code)
            ->first();
    }

    public function getManagedBookings(string $role, int $userId, ?string $status = null): array
    {
        $builder = $this->select('bookings.*, events.event_name, events.event_date, users.name AS customer_name, users.email AS customer_email')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('bookings.booking_date', 'DESC');

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        }
        if ($status) {
            $builder->where('bookings.status', $status);
        }

        return $builder->findAll();
    }
}
