<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Pastikan hanya menerima POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses tidak valid.");
}

// Periksa CSRF Token
$token = $_POST['csrf_token'] ?? '';

if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    exit("Permintaan tidak valid. Silakan muat ulang halaman.");
}

// Periksa ID peserta
$id = (int) ($_POST['id_siswa'] ?? 0);

if ($id <= 0) {
    exit("ID peserta tidak valid.");
}

try {
    $koneksi->begin_transaction();

    // Hapus data pendaftaran
    $stmt1 = $koneksi->prepare(
        "DELETE FROM pendaftaran WHERE id_siswa = ?"
    );
    $stmt1->bind_param("i", $id);
    $stmt1->execute();

    // Hapus data siswa
    $stmt2 = $koneksi->prepare(
        "DELETE FROM siswa WHERE id_siswa = ?"
    );
    $stmt2->bind_param("i", $id);
    $stmt2->execute();

    $koneksi->commit();

    header("Location: daftar_perserta.php");
    exit;

} catch (Throwable $e) {
    $koneksi->rollback();
    echo "Gagal menghapus data peserta.";
}
?>

