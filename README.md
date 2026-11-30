# Website Profil Perusahaan & CRUD REST API (PT Makmur Jaya)

Proyek ini dibuat untuk memenuhi tugas Uts mata kuliah **Pemrograman Web**, yang mencakup pengembangan **Website Profil Perusahaan (Project 1)** menggunakan PHP, MySQL, Bootstrap 5, dan JavaScript, serta **CRUD REST API (Project 2)** yang terintegrasi dalam satu repository.

---

## Identitas Mahasiswa
* **NPM:** 24552011225
* **Nama:** Muhammad Fathal Mustaqim
* **Kelas:** TIF RP 24E CNS

---

## Teknologi yang Digunakan
* **Backend:** PHP Native (PDO)
* **Database:** MySQL (`db_perusahaan`)
* **Frontend:** HTML5, CSS3, Bootstrap 5.3, JavaScript (Validasi Form)
* **API Testing Tool:** Bruno

---

## Struktur Folder Proyek
```text
uts_pemrograman_web/
├── api/
│   └── informasi.php             # Endpoint CRUD REST API (GET, POST, PUT, DELETE)
├── config/
│   └── koneksi.php               # Konfigurasi koneksi database MySQL (PDO)
├── includes/
│   ├── header.php                # Komponen Navbar & CDN Bootstrap 5
│   └── footer.php                # Komponen Footer dengan format Copyright
├── screenshots/                  # Folder penyimpanan dokumentasi gambar
│   ├── halaman-utama.jpg
│   ├── halaman-detail.jpg
│   ├── halaman-register.PNG
│   ├── halaman-login.PNG
│   ├── halaman-dashboard.PNG
│   ├── halaman-informasi-data.PNG
│   ├── halaman-tambah-data.PNG
│   ├── halaman-update-data.PNG
│   └── halaman-delete-data.PNG
├── database.sql                  # Struktur tabel dan data dummy
├── index.php                     # Halaman Utama Website
├── detail.php                    # Halaman Detail Informasi
├── register.php                  # Halaman Registrasi Pengguna
├── login.php                     # Halaman Login (dengan validasi JavaScript If)
├── dashboard.php                 # Halaman Menu Utama (Dashboard setelah login)
├── logout.php                    # Proses Logout / Hapus Session
└── README.md                     # Dokumentasi Proyek
```

---

## Berikut screenshots dari setiap tahapan

### 1. Halaman Utama (`index.php`)
![Halaman Utama](screenshots/halaman-utama.PNG)

### 2. Halaman Login (`login.php`)
![Halaman Dashboard](screenshots/halaman-dashboard.PNG)

### 3. Halaman Register (`Register.php`)
![Halaman Dashboard](screenshots/halaman-register.PNG)

### 4. Halaman Dashboard (`dashboard.php`)
![Halaman Dashboard](screenshots/halaman-dashboard.PNG)

### 5. Halaman Detail (`detail.php`)
![Halaman Dashboard](screenshots/halaman-detail.PNG)

### 6. Halaman GET DATA
![Halaman Get Data](screenshots/halaman-informasi-data.PNG)

### 7. Halaman POST DATA
![Halaman Post Data](screenshots/halaman-tambah-data.PNG)

### 8. Halaman PUT DATA
![Halaman Put Data](screenshots/halaman-update-data.PNG)

### 9. Halaman DELETE DATA
![Halaman Delete Data](screenshots/halaman-delete-data.PNG)
---