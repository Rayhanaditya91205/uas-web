<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\UserModel;
use Config\Services;

class PaymentController extends BaseController
{
    protected $paymentModel;
    protected $serverKey;
    protected $isProduction;
    protected $isSanitized;
    protected $is3ds;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->serverKey = env('midtrans.serverKey');
        $this->isProduction = env('midtrans.isProduction') === 'true';
        $this->isSanitized = true;
        $this->is3ds = true;
    }

    public function index()
    {
        $userId = session()->get('id');
        $data = [
            'title' => 'Daftar Transaksi Saya',
            'payments' => $this->paymentModel->getPaymentsWithUser($userId)
        ];

        return view('user/payments', $data);
    }

    public function checkout()
    {
        // Dummy data untuk simulasi checkout (misal: langganan Premium)
        $data = [
            'title' => 'Premium Membership Checkout',
            'item' => [
                'name' => 'Premium Membership (1 Month)',
                'price' => 50000,
                'description' => 'Akses eksklusif ke semua fitur premium Kuliner Nusantara.'
            ]
        ];

        return view('user/checkout', $data);
    }

    public function process()
    {
        if (empty($this->serverKey) || $this->serverKey === 'YOUR_MIDTRANS_SERVER_KEY') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Midtrans Server Key is not configured.'
            ]);
        }

        $userId = session()->get('id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $orderId = 'INV-' . time() . '-' . $userId;
        $amount = 50000; // Harga statis untuk demo

        // Payload untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user['username'],
                'email' => $user['username'] . '@example.com', // Fallback karena tabel user tidak ada email
            ],
            'item_details' => [
                [
                    'id' => 'PREMIUM_01',
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Premium Membership (1 Month)',
                ]
            ]
        ];

        try {
            // Memanggil Snap API Midtrans (Manual CURL agar tidak perlu library tambahan)
            $auth = base64_encode($this->serverKey . ':');
            $client = Services::curlrequest();
            $url = $this->isProduction ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = $client->post($url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . $auth
                ],
                'json' => $params
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['token'])) {
                // Simpan transaksi awal ke database
                $this->paymentModel->insert([
                    'order_id' => $orderId,
                    'user_id' => $userId,
                    'amount' => $amount,
                    'status' => 'pending',
                    'snap_token' => $result['token']
                ]);

                return $this->response->setJSON([
                    'success' => true,
                    'snap_token' => $result['token']
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mendapatkan token pembayaran.'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Midtrans Callback/Webhook Handler
     */
    public function callback()
    {
        $json = $this->request->getJSON(true);
        if (!$json) return $this->response->setStatusCode(400);

        $orderId = $json['order_id'];
        $status = $json['transaction_status'];
        $paymentType = $json['payment_type'] ?? '';
        $transactionId = $json['transaction_id'];

        $payment = $this->paymentModel->where('order_id', $orderId)->first();
        if (!$payment) return $this->response->setStatusCode(404);

        // Update Status Berdasarkan Midtrans
        $finalStatus = 'pending';
        if ($status == 'capture' || $status == 'settlement') {
            $finalStatus = 'success';
        } else if ($status == 'deny' || $status == 'expire' || $status == 'cancel') {
            $finalStatus = 'failed';
        }

        $this->paymentModel->update($payment['id'], [
            'status' => $finalStatus,
            'payment_type' => $paymentType,
            'transaction_id' => $transactionId,
            'raw_response' => json_encode($json)
        ]);

        // Simulasi Notifikasi Dashboard/Email
        if ($finalStatus == 'success') {
            // Logika upgrade user ke Premium bisa diletakkan di sini
        }

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function success()
    {
        return view('user/payment_success', ['title' => 'Pembayaran Berhasil']);
    }

    public function processBooking($orderId)
    {
        $userId = session()->get('id');
        $payment = $this->paymentModel->where('order_id', $orderId)->where('user_id', $userId)->first();
        
        if (!$payment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaksi tidak ditemukan.']);
        }

        if ($payment['snap_token']) {
            return $this->response->setJSON(['success' => true, 'snap_token' => $payment['snap_token']]);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int)$payment['amount'],
            ],
            'customer_details' => [
                'first_name' => $user['username'],
                'email' => $user['username'] . '@example.com',
            ],
        ];

        try {
            $auth = base64_encode($this->serverKey . ':');
            $client = Services::curlrequest();
            $url = $this->isProduction ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = $client->post($url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . $auth
                ],
                'json' => $params
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['token'])) {
                $this->paymentModel->update($payment['id'], ['snap_token' => $result['token']]);
                return $this->response->setJSON(['success' => true, 'snap_token' => $result['token']]);
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Gagal mendapatkan token.']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
