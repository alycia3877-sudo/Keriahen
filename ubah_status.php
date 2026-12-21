<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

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

// Ambil data
$id = (int) ($_POST["id_pendaftaran"] ?? 0);
$status = $_POST["status"] ?? "";

$statusValid = ["Diterima", "Ditolak"];

if ($id <= 0 || !in_array($status, $statusValid, true)) {
    exit("Data tidak valid.");
}

// Update status pendaftaran
$stmt = $koneksi->prepare(
    "UPDATE pendaftaran SET status = ? WHERE id_pendaftaran = ?"
);

$stmt->bind_param("si", $status, $id);
$stmt->execute();

$stmt->close();
$koneksi->close();

header("Location: daftar_perserta.php");
exit;
?>