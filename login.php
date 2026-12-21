<?php
session_start();

if (isset($_SESSION['id_admin'])) {
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin KERIAHEN</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-login">

    <div class="login-container">
        <div class="login-box">
            <h2>Login Admin</h2>
            <p>Kursus Menjahit KERIAHEN</p>

            <form action="proses_login.php" method="POST">
                <label>Username</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit">Masuk</button>
            </form>

            <a href="index.html">Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>