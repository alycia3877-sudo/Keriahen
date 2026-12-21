<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_admin = (int) $_SESSION['id_admin'];

$stmt = $koneksi->prepare(
    "SELECT username, password, nama_admin
     FROM admin
     WHERE id_admin = ?"
);

$stmt->bind_param("i", $id_admin);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

if (!$admin) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$pesan = $_SESSION['pesan_pengaturan'] ?? "";
$jenis_pesan = $_SESSION['jenis_pesan'] ?? "";

unset($_SESSION['pesan_pengaturan'], $_SESSION['jenis_pesan']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Akun Admin - KERIAHEN</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pengaturan.css">
</head>

<body>

    <div class="pengaturan-container">

        <div class="pengaturan-box">

            <h2>⚙️ Pengaturan Akun Admin</h2>

            <p>
                Ubah username atau password akun admin KERIAHEN.
            </p>

            <?php if ($pesan !== "") : ?>

                <div class="pesan <?= $jenis_pesan === 'sukses' ? 'sukses' : 'gagal'; ?>">
                    <?= htmlspecialchars($pesan); ?>
                </div>

            <?php endif; ?>

            <form action="proses_pengaturan.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>"
                >

                <label>Nama Admin</label>

                <input
                    type="text"
                    value="<?= htmlspecialchars($admin['nama_admin']); ?>"
                    disabled
                >

                <label>Username Baru</label>

                <input
                    type="text"
                    name="username"
                    value="<?= htmlspecialchars($admin['username']); ?>"
                    maxlength="50"
                    required
                >

                <label>Password Lama</label>

                <input
                    type="password"
                    name="password_lama"
                    autocomplete="current-password"
                    required
                >

                <p class="keterangan">
                    Masukkan password lama untuk mengonfirmasi perubahan.
                </p>

                <hr>

                <label>Password Baru</label>

                <input
                    type="password"
                    name="password_baru"
                    autocomplete="new-password"
                    minlength="8"
                >

                <p class="keterangan">
                    Kosongkan jika hanya ingin mengganti username.
                    Password baru minimal 8 karakter.
                </p>

                <label>Konfirmasi Password Baru</label>

                <input
                    type="password"
                    name="konfirmasi_password"
                    autocomplete="new-password"
                    minlength="8"
                >

                <button type="submit" class="tombol-simpan">
                    Simpan Perubahan
                </button>

            </form>

            <a href="admin.php" class="tombol-kembali">
                ← Kembali ke Dashboard Admin
            </a>

        </div>

    </div>

</body>
</html>
