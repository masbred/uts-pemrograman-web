<?php
require 'config/koneksi.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM informasi ORDER BY id DESC");
$data_informasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <h1 class="display-6 fw-bold text-primary">Selamat Datang di PT Makmur Jaya</h1>
    <p class="col-md-8 fs-5 text-muted">Solusi inovatif untuk transformasi digital bisnis Anda. Temukan profil, layanan, dan berita terbaru perusahaan kami di bawah ini.</p>
</div>

<h3 class="mb-3 fw-semibold">Informasi Perusahaan</h3>
<div class="row g-4">
    <?php foreach ($data_informasi as $info): ?>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="<?= htmlspecialchars($info['gambar']) ?>" class="card-img-top" alt="Gambar" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-info text-dark w-auto align-self-start mb-2"><?= htmlspecialchars($info['kategori']) ?></span>
                <h5 class="card-title"><?= htmlspecialchars($info['judul']) ?></h5>
                <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($info['ringkasan']) ?></p>
                <!-- Mengarah ke Halaman Detail Informasi -->
                <a href="detail.php?id=<?= $info['id'] ?>" class="btn btn-outline-primary mt-2">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>