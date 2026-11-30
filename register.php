<?php
require 'config/koneksi.php';
include 'includes/header.php';

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $email, $password]);
        $pesan = "<div class='alert alert-success'>Registrasi berhasil! Silakan <a href='login.php'>Login di sini</a>.</div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Email sudah terdaftar atau terjadi kesalahan!</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h3 class="text-center fw-bold mb-3">Registrasi Akun</h3>
            <?= $pesan ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>