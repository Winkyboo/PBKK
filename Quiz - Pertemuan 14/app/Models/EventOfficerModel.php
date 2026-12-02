<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table         = 'event_officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['event_id', 'officer_id', 'assigned_at'];

    public function isOfficerAssigned(int $eventId, int $officerId): bool
    {
        return $this->where(['event_id' => $eventId, 'officer_id' => $officerId])->countAllResults() > 0;
    }

    public function getOfficerIdsForEvent(int $eventId): array
    {
        $rows = $this->where('event_id', $eventId)->findAll();
        return array_map(static fn($r) => (int) $r['officer_id'], $rows);
    }
}
