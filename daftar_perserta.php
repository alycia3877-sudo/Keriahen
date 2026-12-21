<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

// Membuat CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include "koneksi.php";


// Mengambil kata pencarian
$cari = trim($_GET['cari'] ?? '');

// Mengambil filter status
$status = $_GET['status'] ?? '';

// Memastikan status yang dipilih valid
$statusValid = ['Menunggu', 'Diterima', 'Ditolak'];

if (!in_array($status, $statusValid, true)) {
    $status = '';
}
// databasenya
// Query data pendaftaran
$sql = "SELECT
            p.id_pendaftaran,
            p.kode_pendaftaran,
            s.id_siswa,
            s.kode_peserta,
            s.nama_siswa,
            s.email,
            s.no_hp,
            k.nama_kelas,
            p.tanggal_daftar,
            p.status
        FROM pendaftaran p
        JOIN siswa s ON p.id_siswa = s.id_siswa
        JOIN kelas k ON p.id_kelas = k.id_kelas
        WHERE (
            s.nama_siswa LIKE ?
            OR s.kode_peserta LIKE ?
            OR p.kode_pendaftaran LIKE ?
        )
        AND (? = '' OR p.status = ?)
        ORDER BY p.id_pendaftaran DESC";

// Menyiapkan pencarian dan filter
$stmt = $koneksi->prepare($sql);

$kataKunci = "%" . $cari . "%";

$stmt->bind_param(
    "sssss",
    $kataKunci,
    $kataKunci,
    $kataKunci,
    $status,
    $status
);

$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Peserta KERIAHEN</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="halaman-data-peserta">

    <div class="judul-halaman">
        <h2>Data Pendaftaran Siswa</h2>

        <a href="admin.php" class="tombol-home"
           title="Kembali ke Admin">
            🚪←🏃
        </a>
    </div>

    <!-- Form Pencarian -->
    
<div class="pencarian-peserta">

    <form action="daftar_perserta.php" method="GET">

        <input
            type="text"
            name="cari"
            placeholder="Cari nama, kode peserta, atau kode pendaftaran..."
            value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <!-- Filter Status -->
        <select name="status">

            <option value=""
                <?= $status == '' ? 'selected' : ''; ?>>
                all
            </option>

            <option value="Menunggu"
                <?= $status == 'Menunggu' ? 'selected' : ''; ?>>
                Menunggu
            </option>

            <option value="Diterima"
                <?= $status == 'Diterima' ? 'selected' : ''; ?>>
                Diterima
            </option>

            <option value="Ditolak"
                <?= $status == 'Ditolak' ? 'selected' : ''; ?>>
                Ditolak
            </option>

        </select>

        <button type="submit" class="tombol-cari">
            Cari
        </button>

        <a href="daftar_perserta.php" class="tombol-reset">
            Reset
        </a>

    </form>

</div>

    <!-- Tabel Data Peserta -->
    <div class="tabel-container">

        <table class="tabel-peserta">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pendaftaran</th>
                    <th>Kode Peserta</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Kelas</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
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
                        <?= htmlspecialchars($row['kode_pendaftaran']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['kode_peserta']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_siswa']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['no_hp']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_kelas']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tanggal_daftar']); ?>
                    </td>

                    <!-- Kolom Status -->
                    <td>

                        <?php if ($row['status'] == 'Diterima') : ?>

                            <span class="status-diterima">
                                Diterima
                            </span>

                        <?php elseif ($row['status'] == 'Ditolak') : ?>

                            <span class="status-ditolak">
                                Ditolak
                            </span>

                        <?php else : ?>

                            <span class="status-menunggu">
                                Menunggu
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- Kolom Aksi -->
                    <td>

                        <!-- Tombol Edit -->
                        <a
                            href="edit_peserta.php?id=<?= $row['id_siswa']; ?>"
                            class="tombol-edit">
                            Edit
                        </a>

                       <!-- Form Ubah Status -->
                        <?php if ($row['status'] == 'Menunggu') : ?>

                <form action="ubah_status.php" method="POST">

                         <!-- CSRF Token -->
                        <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>"
                        >

                        <input
                            type="hidden"
                            name="id_pendaftaran"
                            value="<?= $row['id_pendaftaran']; ?>"
                        >

                    <button
                        type="submit"
                        name="status"
                        value="Diterima"
                        class="tombol-terima"
                        onclick="return confirm('Yakin menerima pendaftaran ini?');">
                        Terima
                    </button>

                    <button
                        type="submit"
                        name="status"
                        value="Ditolak"
                        class="tombol-tolak"
                        onclick="return confirm('Yakin menolak pendaftaran ini?');">
                        Tolak
                    </button>

                </form>

                    <?php endif; ?>
                        <!-- Tombol WhatsApp -->
                        <?php
                        if (
                            $row['status'] == 'Diterima' ||
                            $row['status'] == 'Ditolak'
                        ) {

                            $nomorWA = preg_replace('/\D/', '', $row['no_hp']);

                            if (substr($nomorWA, 0, 1) == '0') {
                                $nomorWA = '62' . substr($nomorWA, 1);
                            }

                            if ($row['status'] == 'Diterima') {

                                $pesan = "Halo *" . $row['nama_siswa'] . "*.\n\n" .
                                        "Kami dari *KURSUS MENJAHIT KERIAHEN* ingin menginformasikan status pendaftaran Anda saat ini.\n\n" .
                                        "Selamat! Pendaftaran Anda telah *DITERIMA*.\n\n" .
                                        "Terima kasih telah mendaftar. Sampai jumpa di kelas bersama kami!\n\n" .
                                        "Salam hangat,\n" .
                                        "*KURSUS MENJAHIT KERIAHEN*";

                            } else {

                                $pesan = "Halo *" . $row['nama_siswa'] . "*.\n\n" .
                                "Kami dari *KURSUS MENJAHIT KERIAHEN* ingin menginformasikan status pendaftaran Anda saat ini.\n\n" .
                                "Mohon maaf, pendaftaran Anda saat ini *BELUM DAPAT KAMI TERIMA*.\n\n" .
                                "Terima kasih atas minat dan kepercayaan Anda kepada KURSUS MENJAHIT KERIAHEN.\n\n" .
                                "Semoga ada kesempatan untuk bergabung bersama kami di lain waktu.\n\n" .
                                "Salam hangat,\n" .
                                "*KURSUS MENJAHIT KERIAHEN*";
                            }

                            $linkWA = "https://wa.me/" . $nomorWA .
                                "?text=" . urlencode($pesan);
                        ?>

                            <a
                                href="<?= htmlspecialchars($linkWA); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="tombol-wa">
                                Hubungi via WhatsApp
                            </a>

                        <?php } ?>

                        <!-- Tombol Hapus -->
                        <form
                            action="hapus_peserta.php"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>"
                            >

                            <input
                                type="hidden"
                                name="id_siswa"
                                value="<?= $row['id_siswa']; ?>"
                            >

                            <button
                                type="submit"
                                class="tombol-hapus">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            <?php
                endwhile;

            else :
            ?>

                <tr>
                    <td colspan="10" class="data-kosong">
                        Data peserta tidak ditemukan.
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
