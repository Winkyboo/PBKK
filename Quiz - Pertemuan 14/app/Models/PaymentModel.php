<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id', 'payment_reference', 'payment_method', 'amount', 'payment_status', 'paid_at',
    ];

    public function getManagedPayments(string $role, int $userId): array
    {
        $builder = $this->select('payments.*, bookings.booking_code, bookings.status AS booking_status, events.event_name, users.name AS customer_name')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('payments.created_at', 'DESC');

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        }

        return $builder->findAll();
    }
}
