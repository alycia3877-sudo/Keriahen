<?php
session_start();

// Periksa apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";
//bagian data basenya
// Menghitung total peserta
$sqlPeserta = "SELECT COUNT(*) AS total FROM siswa";
$dataPeserta = $koneksi->query($sqlPeserta);
$totalPeserta = $dataPeserta->fetch_assoc()['total'];

// Menghitung pendaftaran menunggu
$sqlMenunggu = "SELECT COUNT(*) AS total FROM pendaftaran WHERE status = 'Menunggu'";
$dataMenunggu = $koneksi->query($sqlMenunggu);
$totalMenunggu = $dataMenunggu->fetch_assoc()['total'];

// Menghitung pendaftaran diterima
$sqlDiterima = "SELECT COUNT(*) AS total FROM pendaftaran WHERE status = 'Diterima'";
$dataDiterima = $koneksi->query($sqlDiterima);
$totalDiterima = $dataDiterima->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin KERIAHEN</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>KERIAHEN</h2>
        <p class="label-admin">ADMINISTRATOR</p>

        <div class="profil-admin">
            <div class="ikon-admin">👤</div>
            <div>
                <strong>Administrator</strong>
                <small>Admin KERIAHEN</small>
            </div>
        </div>

        <nav>
            <a href="admin.php" class="aktif">Dashboard</a>
            <a href="daftar_perserta.php">Data Peserta</a>
            <a href="data_siswa.php">Data Siswa</a>
            <a href="index.html">Kembali ke Website</a>
            <a href="pengaturan_akun.php" class="menu-pengaturan">⚙️ Pengaturan Akun</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="konten-dashboard">

        <h1>Dashboard Admin</h1>
        <p>Selamat datang di halaman pengelolaan Kursus Menjahit KERIAHEN.</p>

        <div class="ringkasan">

            <div class="kartu-dashboard">
                <h3>Total Peserta</h3>
                <h2><?= $totalPeserta; ?></h2>
                <p>Seluruh peserta terdaftar</p>
            </div>

            <div class="kartu-dashboard">
                <h3>Menunggu</h3>
                <h2><?= $totalMenunggu; ?></h2>
                <p>Pendaftaran menunggu</p>
            </div>

            <div class="kartu-dashboard">
                <h3>Diterima</h3>
                <h2><?= $totalDiterima; ?></h2>
                <p>Pendaftaran diterima</p>
            </div>

        </div>

        <div class="menu-dashboard">
            <h2>Menu Pengelolaan</h2>

            <a href="daftar_perserta.php" class="menu-item">
                👥 Kelola Data Peserta
            </a>
        </div>

    </main>

</div>

</body>
</html>
