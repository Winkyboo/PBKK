<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table         = 'roles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['role_name', 'description'];

    public function findByName(string $name): ?array
    {
        return $this->where('role_name', $name)->first();
    }
}
