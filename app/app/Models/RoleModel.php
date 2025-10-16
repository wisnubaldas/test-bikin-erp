<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table            = 'roles';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps    = true;
    protected $returnType       = 'array';

    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
