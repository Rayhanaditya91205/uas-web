<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;
use App\Models\LoginLogModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Update last login (Optional, ignore if fails)
            try {
                $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
                
                $loginLogModel = new LoginLogModel();
                $loginLogModel->insert([
                    'user_id'    => $user['id'],
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent()->getAgentString()
                ]);
            } catch (\Exception $e) {}

            session()->set([
                'id'         => $user['id'],
                'username'   => $user['username'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);

            return redirect()->to('/');
        }

        return redirect()->back()->with('error', 'Username atau password salah.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $userModel = new UserModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ];

        $userId = $userModel->insert($data);
        if ($userId) {
            // Otomatis Login setelah daftar
            session()->set([
                'id'         => $userId,
                'username'   => $data['username'],
                'role'       => 'user',
                'isLoggedIn' => true,
            ]);

            return redirect()->to('/')->with('success', 'Registrasi berhasil! Anda otomatis masuk sebagai tamu.');
        }

        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    /**
     * Emergency method to reset admin password and fix database schema
     * Access via: http://localhost:8080/fix-admin
     */
    public function fixAdmin()
    {
        $db = \Config\Database::connect();
        $msg = [];

        try {
            // 1. Perbaiki Struktur Database (Raw SQL)
            if (!$db->fieldExists('last_login', 'users')) {
                $db->query("ALTER TABLE users ADD COLUMN last_login DATETIME NULL AFTER role");
                $msg[] = "Kolom 'last_login' ditambahkan.";
            }

            if (!$db->fieldExists('opening_hours', 'culinary_locations')) {
                $db->query("ALTER TABLE culinary_locations ADD COLUMN opening_hours VARCHAR(100) NULL AFTER photo");
                $msg[] = "Kolom 'opening_hours' ditambahkan.";
            }

            $db->query("CREATE TABLE IF NOT EXISTS login_logs (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL,
                ip_address VARCHAR(45) NOT NULL,
                user_agent TEXT NOT NULL,
                login_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $msg[] = "Tabel 'login_logs' dipastikan ada.";

            $db->query("CREATE TABLE IF NOT EXISTS payments (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                order_id VARCHAR(100) NOT NULL UNIQUE,
                user_id INT UNSIGNED NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
                payment_type VARCHAR(50) NULL,
                transaction_id VARCHAR(100) NULL,
                snap_token VARCHAR(255) NULL,
                raw_response TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $msg[] = "Tabel 'payments' dipastikan ada.";

            $db->query("CREATE TABLE IF NOT EXISTS bookings (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                order_id VARCHAR(100) NOT NULL UNIQUE,
                user_id INT UNSIGNED NOT NULL,
                location_id INT UNSIGNED NOT NULL,
                booking_date DATETIME NOT NULL,
                total_guests INT NOT NULL,
                total_price DECIMAL(10,2) NOT NULL,
                status ENUM('pending', 'success', 'failed', 'cancelled') DEFAULT 'pending',
                notes TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (location_id) REFERENCES culinary_locations(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $msg[] = "Tabel 'bookings' dipastikan ada.";

        // 2. Reset Akun Admin
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $checkAdmin = $db->query("SELECT id FROM users WHERE username = 'admin'")->getRow();

        if ($checkAdmin) {
            $db->query("UPDATE users SET password = ?, role = 'admin' WHERE id = ?", [$passwordHash, $checkAdmin->id]);
            $adminId = $checkAdmin->id;
            $msg[] = "Akun 'admin' di-reset.";
        } else {
            $db->query("INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')", [$passwordHash]);
            $adminId = $db->insertID();
            $msg[] = "Akun 'admin' dibuat.";
        }

        // 2.5 Pastikan Kategori ada
        $db->query("INSERT IGNORE INTO categories (id, name) VALUES (4, 'The Cafe Circle')");

        // 3. Tambahkan 11 Daftar Menu Lengkap dengan Foto Sesuai Tema
        $locModel = new \App\Models\CulinaryLocationModel();
        
        $allLocations = [
            // 5 Menu Awal
            [
                'category_id' => 1,
                'name' => 'Sate Ayam Ponorogo Pak No',
                'description' => 'Sate ayam dengan irisan daging lebar dan bumbu kacang kental yang sangat gurih.',
                'address' => 'Jl. Erlangga Raya, Semarang',
                'opening_hours' => '16:00 - 22:00',
                'photo' => 'https://images.unsplash.com/photo-1529692236671-f1f6e946a8b8?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.7
            ],
            [
                'category_id' => 1,
                'name' => 'Soto Bangkong',
                'description' => 'Soto legendaris khas Semarang dengan kuah bening gurih sejak 1950.',
                'address' => 'Jl. Brigjen Katamso No.1, Semarang',
                'opening_hours' => '07:00 - 20:00',
                'photo' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.8
            ],
            [
                'category_id' => 2,
                'name' => 'Lekker Paimo',
                'description' => 'Jajanan lekker paling dicari di Semarang dengan isian melimpah.',
                'address' => 'Jl. Karang Anyar No.37, Semarang',
                'opening_hours' => '10:00 - 17:00',
                'photo' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.9
            ],
            [
                'category_id' => 3,
                'name' => 'Es Pankuk Pak Yono',
                'description' => 'Kesegaran es krim tradisional dengan potongan pancake legendaris.',
                'address' => 'Jl. Tanjung, Semarang',
                'opening_hours' => '11:00 - 16:00',
                'photo' => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.6
            ],
            [
                'category_id' => 4,
                'name' => 'Kopi Blirik',
                'description' => 'Nikmati kopi terbaik dengan suasana pedesaan yang tenang dan asri.',
                'address' => 'Jl. Kedungmundu Raya, Semarang',
                'opening_hours' => '08:00 - 23:00',
                'photo' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.5
            ],
            // 6 Menu Baru (Steak & Ramen)
            [
                'category_id' => 1,
                'name' => 'The Wagyu Heritage',
                'description' => 'Steakhouse eksklusif dengan pilihan daging Wagyu A5 premium.',
                'address' => 'Kawasan Simpang Lima No. 5, Semarang',
                'opening_hours' => '11:00 - 23:00',
                'photo' => 'https://images.unsplash.com/photo-1546241072-48010ad28c2c?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.9
            ],
            [
                'category_id' => 1,
                'name' => 'Imperial Steak & Grill',
                'description' => 'Teknik grill modern dengan bumbu rahasia bangsawan.',
                'address' => 'Jl. Pemuda No. 150, Semarang',
                'opening_hours' => '10:00 - 22:00',
                'photo' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.8
            ],
            [
                'category_id' => 1,
                'name' => 'Gatsby Prime Cut',
                'description' => 'Nuansa klasik Eropa dengan sajian steak premium dan wine.',
                'address' => 'Kawasan Kota Lama, Semarang',
                'opening_hours' => '17:00 - 00:00',
                'photo' => 'https://images.unsplash.com/photo-1558030006-450675393462?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.7
            ],
            [
                'category_id' => 1,
                'name' => 'Shogun Ramen House',
                'description' => 'Kuah kaldu kental 12 jam dengan mie buatan tangan.',
                'address' => 'Jl. Pandanaran No. 88, Semarang',
                'opening_hours' => '11:00 - 21:00',
                'photo' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.9
            ],
            [
                'category_id' => 1,
                'name' => 'Sakura Royale Ramen',
                'description' => 'Ramen otentik dengan kemewahan bahan impor Jepang.',
                'address' => 'Mall Paragon Lt. 2, Semarang',
                'opening_hours' => '10:00 - 22:00',
                'photo' => 'https://images.unsplash.com/photo-1591814441344-9c037996c921?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.6
            ],
            [
                'category_id' => 1,
                'name' => 'Nami Island Ramen',
                'description' => 'Fusion Ramen dengan cita rasa berani di suasana taman Zen.',
                'address' => 'Jl. S. Parman No. 45, Semarang',
                'opening_hours' => '11:00 - 22:00',
                'photo' => 'https://images.unsplash.com/photo-1623341214825-9f4f963727da?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved', 'rating_avg' => 4.7
            ],
        ];

        foreach ($allLocations as $loc) {
            $exists = $locModel->where('name', $loc['name'])->first();
            if (!$exists) {
                $locModel->insert($loc);
            } else {
                $locModel->update($exists['id'], [
                    'photo'         => $loc['photo'],
                    'description'   => $loc['description'],
                    'opening_hours' => $loc['opening_hours'],
                    'category_id'   => $loc['category_id']
                ]);
            }
        }
        $msg[] = "Semua 11 Menu telah diperbarui dengan foto tematik dan kategori yang benar.";

            // 4. FORCE LOGIN (Langsung masukkan ke session)
            session()->set([
                'id'         => $adminId,
                'username'   => 'admin',
                'role'       => 'admin',
                'isLoggedIn' => true,
            ]);
            $msg[] = "<b>Sesi Login Admin berhasil dipasang secara otomatis!</b>";

        } catch (\Exception $e) {
            return "Terjadi Kesalahan: " . $e->getMessage();
        }

        $info = implode("<br> - ", $msg);
        
        return "<div style='font-family: sans-serif; padding: 40px; text-align: center;'>
                    <h2 style='color: #22c55e;'>BERHASIL DIPERBAIKI!</h2>
                    <div style='text-align: left; background: #f8fafc; padding: 20px; border-radius: 12px; display: inline-block; border: 1px solid #e2e8f0;'>
                        - $info
                    </div>
                    <p style='margin-top: 20px; color: #64748b;'>Anda sekarang sudah otomatis masuk sebagai Admin.</p>
                    <a href='/' style='display: inline-block; margin-top: 10px; padding: 12px 24px; background: #0f172a; color: white; text-decoration: none; border-radius: 99px; font-weight: bold;'>Buka Dashboard Utama</a>
                    <br><br>
                    <p style='font-size: 12px; color: #94a3b8;'>Gunakan username: <b>admin</b> dan password: <b>admin123</b> jika nanti ingin login kembali.</p>
                </div>";
    }
}
