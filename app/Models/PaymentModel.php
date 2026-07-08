<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'user_id',
        'amount',
        'status',
        'payment_type',
        'transaction_id',
        'snap_token',
        'raw_response'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get user payments with user details
     */
    public function getPaymentsWithUser($userId = null)
    {
        $builder = $this->select('payments.*, users.username')
                        ->join('users', 'users.id = payments.user_id');
        
        if ($userId) {
            $builder->where('payments.user_id', $userId);
        }

        return $builder->orderBy('created_at', 'DESC')->findAll();
    }
}
