<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once "koneksi.php";

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses tidak valid.");
}

// Mengambil data dari formulir
$nama = trim($_POST["nama_siswa"] ?? "");
$email = trim($_POST["email"] ?? "");
$hp = trim($_POST["no_hp"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$id_kelas = (int) ($_POST["id_kelas"] ?? 0);

// Validasi data kosong dan email
if (
    $nama === "" ||
    $email === "" ||
    $hp === "" ||
    $alamat === "" ||
    $id_kelas <= 0 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    exit("Data tidak lengkap atau email tidak valid.");
}

// Validasi panjang data
if (
    mb_strlen($nama) > 100 ||
    strlen($hp) > 20 ||
    mb_strlen($alamat) > 500
) {
    exit("Data terlalu panjang.");
}

try {

    // Memulai transaksi database
    $koneksi->begin_transaction();

    // Memeriksa apakah kelas tersedia
    $cek = $koneksi->prepare(
        "SELECT id_kelas FROM kelas WHERE id_kelas = ?"
    );

    $cek->bind_param("i", $id_kelas);
    $cek->execute();

    $hasilCek = $cek->get_result();
    $kelasAda = $hasilCek->num_rows > 0;

    $cek->close();

    if (!$kelasAda) {
        throw new Exception("Kelas tidak ditemukan.");
    }

    // Membuat kode sementara peserta
    $kodeSementara = "TMPK" . bin2hex(random_bytes(8));

    // Menyimpan data peserta
    $stmt = $koneksi->prepare(
        "INSERT INTO siswa
        (kode_peserta, nama_siswa, email, no_hp, alamat)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $kodeSementara,
        $nama,
        $email,
        $hp,
        $alamat
    );

    $stmt->execute();

    // Mengambil ID peserta yang baru dibuat
    $id_siswa = $koneksi->insert_id;

    $stmt->close();

    // Membuat kode peserta otomatis
    $kodePeserta = "K" . str_pad($id_siswa, 3, "0", STR_PAD_LEFT);

    // Memperbarui kode peserta
    $updateSiswa = $koneksi->prepare(
        "UPDATE siswa SET kode_peserta = ? WHERE id_siswa = ?"
    );

    $updateSiswa->bind_param(
        "si",
        $kodePeserta,
        $id_siswa
    );

    $updateSiswa->execute();
    $updateSiswa->close();

    // Membuat kode sementara pendaftaran
    $kodeSementaraDaftar = "TMPD" . bin2hex(random_bytes(8));

    // Menyimpan data pendaftaran
    $daftar = $koneksi->prepare(
        "INSERT INTO pendaftaran
        (kode_pendaftaran, id_siswa, id_kelas, tanggal_daftar, status)
        VALUES (?, ?, ?, CURDATE(), 'Menunggu')"
    );

    $daftar->bind_param(
        "sii",
        $kodeSementaraDaftar,
        $id_siswa,
        $id_kelas
    );

    $daftar->execute();

    // Mengambil ID pendaftaran yang baru dibuat
    $id_pendaftaran = $koneksi->insert_id;

    $daftar->close();

    // Membuat kode pendaftaran otomatis
    $kodePendaftaran = "D" . str_pad(
        $id_pendaftaran,
        3,
        "0",
        STR_PAD_LEFT
    );

    // Memperbarui kode pendaftaran
    $updateDaftar = $koneksi->prepare(
        "UPDATE pendaftaran
        SET kode_pendaftaran = ?
        WHERE id_pendaftaran = ?"
    );

    $updateDaftar->bind_param(
        "si",
        $kodePendaftaran,
        $id_pendaftaran
    );

    $updateDaftar->execute();
    $updateDaftar->close();

    // Menyimpan seluruh perubahan
    $koneksi->commit();

} catch (Throwable $e) {

    // Membatalkan transaksi jika terjadi kesalahan
    try {
        $koneksi->rollback();
    } catch (Throwable $rollbackError) {
        // Mengabaikan error rollback
    }

    // Mencatat kesalahan untuk pemeriksaan
    error_log("Pendaftaran KERIAHEN gagal: " . $e->getMessage());

    exit("Pendaftaran gagal. Silakan periksa data dan coba lagi.");
}

// Menutup koneksi database
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Berhasil - KERIAHEN</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="kotak-kode">

        <h2>Pendaftaran Berhasil!</h2>

        <p>
            Terima kasih telah mendaftar di Kursus Menjahit KERIAHEN.
        </p>

        <p>Nama Peserta:</p>
        <strong>
            <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>
        </strong>

        <p>Kode Peserta:</p>

        <h3 id="kodePeserta">
            <?= htmlspecialchars($kodePeserta, ENT_QUOTES, 'UTF-8'); ?>
        </h3>

        <button type="button" onclick="salinKode('kodePeserta')">
            Salin Kode Peserta
        </button>

        <p>Kode Pendaftaran:</p>

        <h3 id="kodePendaftaran">
            <?= htmlspecialchars($kodePendaftaran, ENT_QUOTES, 'UTF-8'); ?>
        </h3>

        <button type="button" onclick="salinKode('kodePendaftaran')">
            Salin Kode Pendaftaran
        </button>

        <p>Status Pendaftaran:</p>

        <strong>Menunggu Konfirmasi Admin</strong>

        <br><br>

        <a href="index.html">Kembali ke Beranda 🏠</a>

    </div>

    <script>
        function salinKode(id) {
            const kode = document.getElementById(id).innerText;

            navigator.clipboard.writeText(kode)
                .then(function () {
                    alert("Kode berhasil disalin!");
                })
                .catch(function () {
                    alert("Kode gagal disalin. Silakan salin secara manual.");
                });
        }
    </script>

</body>
</html>
