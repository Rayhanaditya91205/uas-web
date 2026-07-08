<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'user_id',
        'location_id',
        'booking_date',
        'total_guests',
        'total_price',
        'status',
        'notes'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get user bookings with location details
     */
    public function getBookingsWithLocation($userId)
    {
        return $this->select('bookings.*, culinary_locations.name as location_name, culinary_locations.photo')
                    ->join('culinary_locations', 'culinary_locations.id = bookings.location_id')
                    ->where('bookings.user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
