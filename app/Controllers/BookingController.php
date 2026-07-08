<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\CulinaryLocationModel;
use App\Models\PaymentModel;
use App\Models\UserModel;
use Config\Services;

class BookingController extends BaseController
{
    protected $bookingModel;
    protected $locationModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->locationModel = new CulinaryLocationModel();
    }

    public function index()
    {
        $userId = session()->get('id');
        $data = [
            'title' => 'My Bookings',
            'bookings' => $this->bookingModel->getBookingsWithLocation($userId)
        ];

        return view('user/bookings', $data);
    }

    public function store($locationId)
    {
        $userId = session()->get('id');
        $location = $this->locationModel->find($locationId);

        if (!$location) {
            return redirect()->back()->with('error', 'Lokasi tidak ditemukan.');
        }

        $bookingDate = $this->request->getPost('booking_date');
        $guests = $this->request->getPost('total_guests');
        
        // Simulasi harga: Rp 50.000 per orang untuk booking fee / deposit
        $pricePerGuest = 50000;
        $totalPrice = $guests * $pricePerGuest;
        $orderId = 'BOOK-' . time() . '-' . $userId;

        $this->bookingModel->insert([
            'order_id' => $orderId,
            'user_id' => $userId,
            'location_id' => $locationId,
            'booking_date' => $bookingDate,
            'total_guests' => $guests,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $this->request->getPost('notes')
        ]);

        // Simpan juga ke tabel payments untuk integrasi Midtrans
        $paymentModel = new PaymentModel();
        $paymentModel->insert([
            'order_id' => $orderId,
            'user_id' => $userId,
            'amount' => $totalPrice,
            'status' => 'pending'
        ]);

        return redirect()->to('/checkout-booking/' . $orderId)->with('success', 'Booking berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function checkout($orderId)
    {
        $booking = $this->bookingModel->where('order_id', $orderId)->first();
        if (!$booking) return redirect()->to('/')->with('error', 'Booking tidak ditemukan.');

        $location = $this->locationModel->find($booking['location_id']);
        $payment = (new PaymentModel())->where('order_id', $orderId)->first();

        $data = [
            'title' => 'Checkout Booking',
            'booking' => $booking,
            'location' => $location,
            'payment' => $payment
        ];

        return view('user/checkout_booking', $data);
    }
}
