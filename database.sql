CREATE DATABASE IF NOT EXISTS db_perusahaan;
USE db_perusahaan;

-- Tabel Users untuk Login & Registrasi
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Informasi Perusahaan (Data Dummy Project 1 & CRUD Project 2)
CREATE TABLE informasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    ringkasan TEXT NOT NULL,
    konten TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'https://via.placeholder.com/600x300',
    tanggal DATE NOT NULL
);

-- Insert Data Dummy Informasi Perusahaan
INSERT INTO informasi (judul, kategori, ringkasan, konten, gambar, tanggal) VALUES
('Profil PT Nusantara Digital', 'Tentang Kami', 'Perusahaan penyedia solusi teknologi informasi dan transformasi digital terkemuka di Indonesia.', 'PT Nusantara Digital berdiri sejak tahun 2018 dengan fokus membantu bisnis beradaptasi di era digital melalui pengembangan aplikasi web, mobile, dan cloud computing.', 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600', '2026-01-10'),
('Layanan Cloud & Keamanan Siber', 'Layanan', 'Infrastruktur server cloud berkecepatan tinggi dengan perlindungan keamanan berlapis.', 'Kami menyediakan layanan manajemen server cloud, audit keamanan jaringan, serta perlindungan data perusahaan 24/7 dengan standar ISO 27001.', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=600', '2026-02-15'),
('Ekspansi Cabang Baru di Bandung', 'Berita', 'Membuka pusat riset dan pengembangan teknologi baru di kota Bandung.', 'Dalam rangka meningkatkan inovasi produk AI dan IoT, PT Nusantara Digital resmi membuka kantor cabang sekaligus pusat pelatihan talenta digital di Bandung.', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600', '2026-03-01');