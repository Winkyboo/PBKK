<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status',
    ];

    public function getPublishedEvents(?string $search = null, ?int $categoryId = null, string $sort = 'soonest', ?int $limit = null): array
    {
        $builder = $this->select("events.*, event_categories.category_name, users.name AS organizer_name,
                (SELECT MIN(tc.price) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.status = 'active' AND tc.deleted_at IS NULL) AS min_price,
                (SELECT COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty), 0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.status = 'active' AND tc.deleted_at IS NULL) AS total_available,
                (SELECT COALESCE(SUM(tc.sold_qty), 0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.deleted_at IS NULL) AS total_sold", false)
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->where('events.status', 'published');

        if ($search) {
            $builder->groupStart()
                ->like('events.event_name', $search)
                ->orLike('events.venue', $search)
                ->orLike('events.description', $search)
                ->groupEnd();
        }

        if ($categoryId) {
            $builder->where('events.category_id', $categoryId);
        }

        switch ($sort) {
            case 'popular':
                $builder->orderBy('total_sold', 'DESC');
                break;
            case 'newest':
                $builder->orderBy('events.created_at', 'DESC');
                break;
            default:
                $builder->orderBy('events.event_date', 'ASC');
        }

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    public function findBySlugWithMeta(string $slug): ?array
    {
        return $this->select('events.*, event_categories.category_name, users.name AS organizer_name, users.email AS organizer_email')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->where('events.slug', $slug)
            ->first();
    }

    public function getManagedEvents(string $role, int $userId): array
    {
        $builder = $this->select('events.*, event_categories.category_name, users.name AS organizer_name,
                (SELECT COALESCE(SUM(tc.quota), 0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.deleted_at IS NULL) AS total_quota,
                (SELECT COALESCE(SUM(tc.sold_qty), 0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.deleted_at IS NULL) AS total_sold,
                (SELECT COALESCE(SUM(tc.reserved_qty), 0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.deleted_at IS NULL) AS total_reserved', false)
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->orderBy('events.event_date', 'ASC');

        if ($role === 'event_organizer') {
            $builder->where('events.organizer_id', $userId);
        } elseif ($role === 'ticket_officer') {
            $builder->join('event_officers', 'event_officers.event_id = events.id')
                ->where('event_officers.officer_id', $userId);
        }

        return $builder->findAll();
    }
}
