<?php
require 'config/koneksi.php';
include 'includes/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM informasi ORDER BY id DESC");
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Langsung tampilkan alert tanpa spasi/margin berlebih -->
<div class="alert alert-success mb-4">
    Halo, Admin <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>! Anda berhasil masuk ke <strong>Halaman Menu Utama</strong>.
</div>

<div class="card shadow-sm border-0 p-4">
    <h4 class="fw-bold mb-3">Manajemen Data Informasi Perusahaan</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                    <td>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">Lihat</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>