# Sistem Pendataan Mahasiswa

Project tugas individu mata kuliah **Pemrograman Web II [+] (3TPWA)** — Sesi #16.

Aplikasi web berbasis **PHP Native** dan **MySQL** untuk mengelola data mahasiswa (NIM, nama, program studi, angkatan, email, dan status akademik) dengan fitur ringkasan statistik, pencarian, filter program studi/status, serta operasi CRUD penuh.

## Fitur Utama
- Ringkasan jumlah mahasiswa (**Total Mahasiswa**, **Mahasiswa Aktif**, dan **Cuti / Lulus**).
- Tambah, ubah, dan hapus data mahasiswa (**CRUD**).
- Validasi sisi server (format email, tahun angkatan, serta pencegahan duplikasi **NIM**).
- Filter berdasarkan program studi dan status akademik (*Aktif*, *Cuti*, *Lulus*).
- Pencarian berdasarkan NIM, nama, atau email.
- Keamanan dasar menggunakan *prepared statements* (`mysqli`) dan *output escaping* (`htmlspecialchars`).

## Teknologi
- PHP 8.x (Native)
- MySQL / MariaDB
- HTML5 & CSS3 (responsif tanpa CDN eksternal)

## Struktur Folder
```text
pendataan-mahasiswa/
├── config.php      # Konfigurasi koneksi database & helper
├── database.sql    # Skema database & contoh data awal
├── index.php       # Dashboard, ringkasan, filter, tabel mahasiswa
├── tambah.php      # Form tambah data mahasiswa
├── edit.php        # Form edit data mahasiswa
├── hapus.php       # Proses hapus data mahasiswa (POST)
├── style.css       # Desain antarmuka responsif
├── .gitignore
└── README.md
```

## Cara Menjalankan di Localhost (XAMPP / Laragon)
1. Salin folder `pendataan-mahasiswa` ke dalam direktori web server:
   - XAMPP: `C:\xampp\htdocs\pendataan-mahasiswa`
   - Laragon: `C:\laragon\www\pendataan-mahasiswa`
2. Jalankan layanan **Apache** dan **MySQL**.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), pilih menu **Import**, lalu pilih file `database.sql` dan klik **Go**.
4. Jika password user `root` MySQL Anda tidak kosong, sesuaikan `DB_USER` dan `DB_PASS` di `config.php`.
5. Buka aplikasi di browser melalui `http://localhost/pendataan-mahasiswa/`.
