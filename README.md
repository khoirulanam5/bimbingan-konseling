# Sistem Informasi Bimbingan Konseling (SIBK)

Sistem Informasi Bimbingan Konseling (SIBK) adalah aplikasi berbasis web yang dirancang untuk membantu proses layanan bimbingan dan konseling di lingkungan sekolah. Sistem ini memfasilitasi pengelolaan data konseling, pemantauan perkembangan siswa, serta komunikasi yang terstruktur antara Guru BK, Wali Kelas, dan Siswa.

## ✨ Fitur Utama

### 👨‍🏫 Guru BK
- Manajemen data siswa
- Pencatatan dan pengelolaan data bimbingan konseling
- Penjadwalan sesi konseling
- Monitoring perkembangan dan riwayat konseling siswa
- Pembuatan laporan konseling

### 🧑‍🏫 Wali Kelas
- Monitoring kondisi dan perkembangan siswa di kelasnya
- Akses riwayat konseling siswa
- Koordinasi dengan Guru BK
- Rekap data siswa per kelas

### 🎓 Siswa
- Melihat jadwal konseling
- Mengajukan permohonan bimbingan konseling
- Melihat riwayat dan hasil konseling
- Akses informasi dan pengumuman terkait layanan BK

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5
- **Database**: MySQL
- **Bahasa Pemrograman**: PHP 8+
- **Web Server**: Apache / Nginx

## 📂 Struktur Proyek (Ringkas)

├── app/
├── bootstrap/
├── config/
├── database/
│ ├── migrations/
│ └── seeders/
├── public/
├── resources/
│ ├── views/
│ └── css/js
├── routes/
├── storage/
└── .env


## ⚙️ Instalasi & Konfigurasi

1. **Clone repository**
   ```bash
   git clone https://github.com/username/sibk.git
   cd sibk

    composer install

    cp .env.example .env
    php artisan key:generate

    DB_DATABASE=nama_database
    DB_USERNAME=username
    DB_PASSWORD=password

    php artisan migrate

    php artisan serve

### 🔐 Akses Database

Untuk mendapatkan akses database (dump / kredensial) atau kebutuhan pengembangan lanjutan,
silakan hubungi nomor kontak yang tercantum pada bio GitHub repository ini. Demi keamanan data, akses database tidak disertakan langsung di dalam repository.