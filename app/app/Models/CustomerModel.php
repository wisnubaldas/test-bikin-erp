<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table         = 'customers';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'name',
        'contact_name',
        'email',
        'phone',
        'address',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
}
