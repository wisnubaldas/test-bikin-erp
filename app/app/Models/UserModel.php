<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'username',
        'password_hash',
        'full_name',
        'email',
        'role_id',
        'is_active',
        'last_login_at',
        'created_at',
        'updated_at',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    public function findActiveByUsername(string $username): ?array
    {
        return $this->where([
            'username'  => $username,
            'is_active' => 1,
        ])->first();
    }

    public function withRoles()
    {
        return $this->select('users.*, roles.name AS role_name, roles.slug AS role_slug')
            ->join('roles', 'roles.id = users.role_id', 'left');
    }
}
