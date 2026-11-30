<?php
require 'config/koneksi.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM informasi WHERE id = ?");
$stmt->execute([$id]);
$info = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    echo "<div class='alert alert-danger'>Informasi tidak ditemukan. <a href='index.php'>Kembali</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="card shadow-sm border-0">
    <img src="<?= htmlspecialchars($info['gambar']) ?>" class="card-img-top" style="max-height: 400px; object-fit: cover;" alt="Banner">
    <div class="card-body p-4">
        <span class="badge bg-primary mb-2"><?= htmlspecialchars($info['kategori']) ?></span>
        <small class="text-muted ms-2">Dipublikasikan: <?= htmlspecialchars($info['tanggal']) ?></small>
        <h2 class="fw-bold mt-2"><?= htmlspecialchars($info['judul']) ?></h2>
        <hr>
        <p class="fs-5" style="line-height: 1.8;"><?= nl2br(htmlspecialchars($info['konten'])) ?></p>
        <a href="index.php" class="btn btn-secondary mt-3">&laquo; Kembali ke Halaman Utama</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>