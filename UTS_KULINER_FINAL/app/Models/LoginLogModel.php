<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginLogModel extends Model
{
    protected $table            = 'login_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'ip_address', 'user_agent', 'login_at'];

    // Dates
    protected $useTimestamps = false; // We use login_at with default CURRENT_TIMESTAMP
}
