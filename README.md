# 👑 Grand Kuliner Nusantara

**Grand Kuliner Nusantara** adalah platform direktori kuliner premium yang membantu pengguna menemukan surga tersembunyi kuliner di Indonesia dengan estetika mewah dan fitur modern.

## 🚀 Fitur Utama

-   **Luxury UI/UX**: Antarmuka bertema "Deep Emerald & Gold" yang elegan dan responsif.
-   **Direktori Lokasi**: Informasi lengkap tempat makan, jam operasional, hingga peta interaktif (Leaflet.js).
-   **Sistem Reservasi (Booking)**: Pesan tempat di restoran favorit secara langsung.
-   **Integrasi Midtrans Payment**: Pembayaran deposit booking dan upgrade keanggotaan menggunakan Payment Gateway terkemuka.
-   **Webservice Cuaca**: Integrasi **OpenWeatherMap API** untuk memantau cuaca di lokasi tujuan sebelum berangkat.
-   **Interaksi Pengguna**: Sistem ulasan (review) dengan foto, rating bintang, dan fitur favorit.
-   **Panel Admin (Majesty Portal)**: Manajemen user, lokasi, ulasan, dan log aktivitas login secara komprehensif.

## 🛠️ Instalasi

1.  **Clone Repository**:
    ```bash
    git clone https://github.com/username/UTS_KULINER_FINAL.git
    cd UTS_KULINER_FINAL
    ```

2.  **Install Dependencies**:
    ```bash
    composer install
    ```

3.  **Konfigurasi Database**:
    -   Buat database baru bernama `db_kuliner_final`.
    -   Impor file `db_kuliner_final.sql` (jika tersedia) atau gunakan fitur migrasi.

4.  **Konfigurasi `.env`**:
    Salin file `env` ke `.env` dan sesuaikan:
    ```env
    app.baseURL = 'http://localhost:8080/'
    database.default.hostname = localhost
    database.default.database = db_kuliner_final
    database.default.username = root
    database.default.password =

    # Integrasi API
    weather.apiKey = MASUKKAN_OPENWEATHERMAP_API_KEY
    midtrans.serverKey = MASUKKAN_MIDTRANS_SERVER_KEY
    midtrans.clientKey = MASUKKAN_MIDTRANS_CLIENT_KEY
    midtrans.isProduction = false
    ```

5.  **Setup Database & Admin**:
    Jalankan perintah berikut melalui browser untuk menginisialisasi tabel dan akun admin:
    `http://localhost:8080/fix-admin`

## ⚙️ Menjalankan Aplikasi

Jalankan server lokal CodeIgniter:
```bash
php spark serve
```
Akses aplikasi di `http://localhost:8080`.

## 🌐 Daftar Endpoint API

### Internal API
-   `GET /api/puaskuliner`: Mengambil data lokasi kuliner dalam format JSON.

### External Integration
-   `GET /external/weather`: Mengambil data cuaca real-time (OpenWeatherMap).
-   `POST /payment/process`: Inisialisasi token Midtrans Snap untuk Premium.
-   `POST /payment/callback`: Webhook notifikasi status pembayaran dari Midtrans.

## 👤 Akun Demo (Test User)

-   **Administrator**:
    -   Username: `admin`
    -   Password: `admin123`
-   **User Biasa**:
    -   Dapat melakukan registrasi langsung di halaman `/register`.

---

© 2026 Grand Kuliner Nusantara by Kelompok UTS. Hak Cipta Dilindungi.
