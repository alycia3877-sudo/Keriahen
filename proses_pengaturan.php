<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

function kembaliDenganPesan($pesan, $jenis = "gagal")
{
    $_SESSION['pesan_pengaturan'] = $pesan;
    $_SESSION['jenis_pesan'] = $jenis;

    header("Location: pengaturan_akun.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pengaturan_akun.php");
    exit;
}

// Memeriksa CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    kembaliDenganPesan("Permintaan tidak valid. Silakan coba lagi.");
}

$id_admin = (int) $_SESSION['id_admin'];

$username = trim($_POST['username'] ?? "");
$password_lama = $_POST['password_lama'] ?? "";
$password_baru = $_POST['password_baru'] ?? "";
$konfirmasi_password = $_POST['konfirmasi_password'] ?? "";

if ($username === "" || strlen($username) > 50) {
    kembaliDenganPesan("Username wajib diisi dan maksimal 50 karakter.");
}

if ($password_lama === "") {
    kembaliDenganPesan("Password lama wajib diisi.");
}

// Mengambil data akun admin
$stmt = $koneksi->prepare(
    "SELECT username, password
     FROM admin
     WHERE id_admin = ?"
);
$stmt->bind_param("i", $id_admin);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

if (!$admin) {
    kembaliDenganPesan("Akun admin tidak ditemukan.");
}

// Memeriksa password lama
if (!password_verify($password_lama, $admin['password'])) {
    kembaliDenganPesan("Password lama yang kamu masukkan salah.");
}

// Memeriksa apakah username sudah digunakan admin lain
$stmt = $koneksi->prepare(
    "SELECT id_admin
     FROM admin
     WHERE username = ? AND id_admin != ?"
);
$stmt->bind_param("si", $username, $id_admin);
$stmt->execute();

$result = $stmt->get_result();
$username_ada = $result->num_rows > 0;
$stmt->close();

if ($username_ada) {
    kembaliDenganPesan("Username tersebut sudah digunakan.");
}

// Jika password baru diisi, validasi dan hash password
if ($password_baru !== "") {

    if (strlen($password_baru) < 8) {
        kembaliDenganPesan("Password baru minimal 8 karakter.");
    }

    if ($password_baru !== $konfirmasi_password) {
        kembaliDenganPesan("Konfirmasi password baru tidak cocok.");
    }

    if (password_verify($password_baru, $admin['password'])) {
        kembaliDenganPesan("Gunakan password baru yang berbeda dari password lama.");
    }

    $hash_password = password_hash(
        $password_baru,
        PASSWORD_DEFAULT
    );

    $stmt = $koneksi->prepare(
        "UPDATE admin
         SET username = ?, password = ?
         WHERE id_admin = ?"
    );

    $stmt->bind_param(
        "ssi",
        $username,
        $hash_password,
        $id_admin
    );

} else {

    // Jika password baru kosong, hanya username yang diubah
    $stmt = $koneksi->prepare(
        "UPDATE admin
         SET username = ?
         WHERE id_admin = ?"
    );

    $stmt->bind_param("si", $username, $id_admin);
}

try {
    $stmt->execute();
    $stmt->close();

    // Memperbarui session setelah perubahan
    session_regenerate_id(true);

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    kembaliDenganPesan(
        "Pengaturan akun berhasil diperbarui.",
        "sukses"
    );

} catch (mysqli_sql_exception $e) {

    error_log("Gagal mengubah akun admin: " . $e->getMessage());

    if (isset($stmt)) {
        $stmt->close();
    }

    kembaliDenganPesan(
        "Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi."
    );
}
?>
