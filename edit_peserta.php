<?php
session_start();

// Periksa apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID peserta tidak ditemukan.");
}

$id = (int) $_GET['id'];

$stmt = $koneksi->prepare(
    "SELECT * FROM siswa WHERE id_siswa = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result();
$peserta = $data->fetch_assoc();

if (!$peserta) {
    die("Data peserta tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <title>Edit Peserta</title>
</head>
<body class="halaman-edit">

<div class="edit-container">
    <div class="edit-box">

        <h2>Edit Data Peserta</h2>
        <p class="deskripsi">Perbarui informasi peserta KERIAHEN</p>

        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="id_siswa"
                   value="<?= htmlspecialchars($peserta['id_siswa']); ?>">

            <label>Nama Peserta</label>
            <input type="text" name="nama_siswa"
                   value="<?= htmlspecialchars($peserta['nama_siswa']); ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($peserta['email']); ?>" required>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                   value="<?= htmlspecialchars($peserta['no_hp']); ?>" required>

            <label>Alamat</label>
            <textarea name="alamat" required><?= htmlspecialchars($peserta['alamat']); ?></textarea>

            <button type="submit">Simpan Perubahan</button>

        </form>

        <a href="daftar_perserta.php" class="tombol-kembali">
            ← Kembali ke Data Peserta
        </a>

    </div>
</div>

</body>
</html>
