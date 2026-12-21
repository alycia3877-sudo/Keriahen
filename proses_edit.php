<?php
session_start();

// Periksa login admin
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

// Periksa kelengkapan data
if (
    !isset($_POST['id_siswa']) ||
    !isset($_POST['nama_siswa']) ||
    !isset($_POST['email']) ||
    !isset($_POST['no_hp']) ||
    !isset($_POST['alamat'])
) {
    exit("Data tidak lengkap.");
}

// Ambil data
$id = (int) $_POST['id_siswa'];
$nama = trim($_POST['nama_siswa']);
$email = trim($_POST['email']);
$no_hp = trim($_POST['no_hp']);
$alamat = trim($_POST['alamat']);

if ($id <= 0) {
    exit("ID peserta tidak valid.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Format email tidak valid.");
}

// Update data peserta
$sql = "UPDATE siswa
        SET nama_siswa = ?, email = ?, no_hp = ?, alamat = ?
        WHERE id_siswa = ?";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssssi", $nama, $email, $no_hp, $alamat, $id);

if ($stmt->execute()) {
    echo "<script>
        alert('Data peserta berhasil diperbarui!');
        window.location='daftar_perserta.php';
    </script>";
} else {
    echo "Gagal memperbarui data peserta.";
}

$stmt->close();
$koneksi->close();
?>
