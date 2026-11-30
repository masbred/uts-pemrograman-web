<?php
require 'config/koneksi.php';
include 'includes/header.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['nama'];
        echo "<script>
                alert('Login berhasil! Selamat datang, " . addslashes($user['nama']) . "');
                window.location.href = 'dashboard.php';
              </script>";
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h3 class="text-center fw-bold mb-3">Login Sistem</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" onsubmit="return validasiLogin()">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" id="email" name="email" class="form-control" placeholder="nama@email.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="******">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Registrasi</a></p>
        </div>
    </div>
</div>

<!-- Poin 3: Fungsi JavaScript dengan struktur percabangan If -->
<script>
function validasiLogin() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (email === "" || password === "") {
        alert("Validasi Gagal: Email dan Password tidak boleh kosong!");
        return false;
    } else if (!email.includes("@")) {
        alert("Validasi Gagal: Format email tidak valid!");
        return false;
    } else if (password.length < 4) {
        alert("Validasi Gagal: Password minimal 4 karakter!");
        return false;
    } else {
        // Jika validasi sesuai, form dikirim untuk diproses menuju Halaman Menu Utama
        return true;
    }
}
</script>

<?php include 'includes/footer.php'; ?>