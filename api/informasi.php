<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require '../config/koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    // READ: Ambil semua data atau berdasarkan ID (?id=1)
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM informasi WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data ?: ["message" => "Data tidak ditemukan"]);
        } else {
            $stmt = $pdo->query("SELECT * FROM informasi ORDER BY id DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    // CREATE: Tambah data informasi baru
    case 'POST':
        if (!empty($input['judul']) && !empty($input['kategori'])) {
            $stmt = $pdo->prepare("INSERT INTO informasi (judul, kategori, ringkasan, konten, gambar, tanggal) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $input['judul'],
                $input['kategori'],
                $input['ringkasan'] ?? '',
                $input['konten'] ?? '',
                $input['gambar'] ?? 'https://via.placeholder.com/600x300',
                $input['tanggal'] ?? date('Y-m-d')
            ]);
            http_response_code(201);
            echo json_encode(["message" => "Data berhasil ditambahkan", "id" => $pdo->lastInsertId()]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Judul dan kategori wajib diisi"]);
        }
        break;

    // UPDATE: Ubah data berdasarkan ID (?id=1)
    case 'PUT':
        $id = $_GET['id'] ?? ($input['id'] ?? null);
        if ($id) {
            $stmt = $pdo->prepare("UPDATE informasi SET judul = ?, kategori = ?, ringkasan = ?, konten = ?, tanggal = ? WHERE id = ?");
            $stmt->execute([
                $input['judul'],
                $input['kategori'],
                $input['ringkasan'],
                $input['konten'],
                $input['tanggal'] ?? date('Y-m-d'),
                $id
            ]);
            echo json_encode(["message" => "Data berhasil diperbarui"]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID wajib disertakan"]);
        }
        break;

    // DELETE: Hapus data berdasarkan ID (?id=1)
    case 'DELETE':
        $id = $_GET['id'] ?? ($input['id'] ?? null);
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM informasi WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["message" => "Data berhasil dihapus"]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID wajib disertakan"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method tidak diizinkan"]);
        break;
}
?>