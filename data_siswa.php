<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

// Mengambil kata pencarian
$cari = trim($_GET['cari'] ?? '');

// Mengambil SEMUA data siswa,
// termasuk yang belum memiliki pendaftaran
$sql = "SELECT
            s.id_siswa,
            s.kode_peserta,
            s.nama_siswa,
            s.email,
            s.no_hp,
            s.alamat,
            p.kode_pendaftaran,
            p.tanggal_daftar,
            p.status,
            k.nama_kelas
        FROM siswa s

        LEFT JOIN pendaftaran p
            ON p.id_pendaftaran = (
                SELECT MAX(p2.id_pendaftaran)
                FROM pendaftaran p2
                WHERE p2.id_siswa = s.id_siswa
            )

        LEFT JOIN kelas k
            ON p.id_kelas = k.id_kelas

        WHERE s.nama_siswa LIKE ?
           OR s.kode_peserta LIKE ?

        ORDER BY s.id_siswa DESC";

$stmt = $koneksi->prepare($sql);

$kataKunci = "%" . $cari . "%";
$stmt->bind_param("ss", $kataKunci, $kataKunci);

$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Siswa KERIAHEN</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="halaman-data-peserta">

    <div class="judul-halaman">
        <h2>Data Siswa KERIAHEN</h2>

        <a href="admin.php" class="tombol-home">
            🚪←🏃
        </a>
    </div>

    <div class="pencarian-peserta">
        <form action="data_siswa.php" method="GET">

            <input
                type="text"
                name="cari"
                placeholder="Cari nama atau kode peserta..."
                value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <button type="submit" class="tombol-cari">
                Cari
            </button>

            <a href="data_siswa.php" class="tombol-reset">
                Reset
            </a>

        </form>
    </div>

    <div class="tabel-container">

        <table class="tabel-peserta">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Peserta</th>
                    <th>Nama Siswa</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Kelas</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;

                if ($data->num_rows > 0) :
                    while ($row = $data->fetch_assoc()) :
                ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($row['kode_peserta'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_siswa'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['email'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['no_hp'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['alamat'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_kelas'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tanggal_daftar'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['status'] ?? 'Belum mendaftar'); ?>
                        </td>
                    </tr>

                <?php
                    endwhile;
                else :
                ?>

                    <tr>
                        <td colspan="9" class="data-kosong">
                            Belum ada data siswa.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</body>
</html>

<?php
$stmt->close();
$koneksi->close();
?>
