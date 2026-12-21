<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses tidak valid.");
}
require_once "koneksi.php";

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $koneksi->prepare(
    "SELECT * FROM admin WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

if ($admin && password_verify($password, $admin['password'])) {

    session_regenerate_id(true);

    $_SESSION['id_admin'] = $admin['id_admin'];
    $_SESSION['nama_admin'] = $admin['nama_admin'];

    header("Location: admin.php");
    exit;

} else {
    echo "<script>
        alert('Username atau password salah!');
        window.location='login.php';
    </script>";
}
?>