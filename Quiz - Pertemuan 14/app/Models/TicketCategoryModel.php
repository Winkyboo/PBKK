<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table          = 'ticket_categories';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'event_id', 'ticket_name', 'price', 'quota', 'reserved_qty', 'sold_qty',
        'max_per_order', 'sale_start', 'sale_end', 'status',
    ];

    public function getByEvent(int $eventId, bool $onlyActive = false): array
    {
        $builder = $this->where('event_id', $eventId)->orderBy('price', 'ASC');
        if ($onlyActive) {
            $builder->where('status', 'active');
        }
        $rows = $builder->findAll();
        foreach ($rows as &$row) {
            $row['available_qty'] = max(0, (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty']);
        }
        return $rows;
    }

    public function availableQty(array $ticket): int
    {
        return max(0, (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty']);
    }
}
