<?php
require_once "koneksi.php";

// Mengambil data kelas dari database
$sql = "SELECT id_kelas, nama_kelas, biaya FROM kelas ORDER BY id_kelas ASC";
$data_kelas = $koneksi->query($sql);

if (!$data_kelas) {
    die("Gagal mengambil data kelas: " . $koneksi->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus KERIAHEN</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h2>Formulir Pendaftaran Kursus Menjahit KERIAHEN</h2>

    <form action="proses_pendaftaran.php" method="POST">

        <label>Nama Lengkap:</label>
        <input type="text" name="nama_siswa"
            placeholder="Masukkan nama lengkap" required>

        <label>Email:</label>
        <input type="email" name="email"
            placeholder="Masukkan email" required>

        <label>Nomor HP:</label>
        <input type="text" name="no_hp"
            placeholder="Masukkan nomor HP" required>

        <label>Alamat:</label>
        <textarea name="alamat"
            placeholder="Masukkan alamat lengkap" required></textarea>

        <label>Pilih Kelas:</label>
        <select name="id_kelas" required>

            <option value="">-- Pilih Kelas --</option>

            <?php while ($kelas = $data_kelas->fetch_assoc()) : ?>

                <option value="<?= (int) $kelas['id_kelas']; ?>">
                    <?= htmlspecialchars($kelas['nama_kelas']); ?>
                    - Rp<?= number_format($kelas['biaya'], 0, ',', '.'); ?>
                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">Daftar Sekarang</button>

        <p style="text-align:center; margin-top:15px;">
            <a href="index.html">Kembali ke Beranda</a>
        </p>

    </form>

</body>
</html>
