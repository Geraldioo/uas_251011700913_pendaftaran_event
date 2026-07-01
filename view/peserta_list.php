<?php
require_once __DIR__ . '/../controller/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$keyword = $_GET['keyword'] ?? '';
$data = $peserta->getAll($keyword)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peserta - Pendaftaran Event</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="wrapper">
    <div class="sidebar">
        <h3>Pendaftaran Event</h3>
        <p>Welcome, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></p>
        <a href="dashboard.php">Dashboard</a>
        <a href="peserta_list.php">Data Peserta</a>
        <a href="peserta_form.php">Tambah Peserta</a>
        <a href="laporan.php">Laporan</a>
        <a href="../controller/AuthController.php?aksi=logout">Logout</a>
    </div>

    <div class="content">
        <div class="topbar">
            <h2>Data Peserta Event</h2>
            <a href="peserta_form.php" class="btn">+ Tambah Peserta</a>
        </div>

        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert"><?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?></div>
        <?php endif; ?>

        <form method="GET" class="search-form">
            <input type="text" name="keyword" placeholder="Cari nama peserta / event / email..." value="<?= htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn">Cari</button>
        </form>

        <div class="card-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>No Telepon</th>
                    <th>Nama Event</th>
                    <th>Tanggal Event</th>
                    <th>Status</th>
                    <th>Bukti Bayar</th>
                    <th>Aksi</th>
                </tr>
                <?php if (count($data) > 0): ?>
                    <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['nama_peserta']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['no_telepon']); ?></td>
                        <td><?= htmlspecialchars($row['nama_event']); ?></td>
                        <td><?= $row['tanggal_event']; ?></td>
                        <td>
                            <?php
                            $kelas = 'badge-menunggu';
                            if ($row['status'] == 'Diterima') $kelas = 'badge-diterima';
                            if ($row['status'] == 'Ditolak') $kelas = 'badge-ditolak';
                            ?>
                            <span class="badge <?= $kelas; ?>"><?= $row['status']; ?></span>
                        </td>
                        <td>
                            <?php if ($row['bukti_pembayaran']): ?>
                                <a href="../uploads/<?= $row['bukti_pembayaran']; ?>" target="_blank">Lihat</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="peserta_form.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
                            <a href="../controller/PesertaController.php?aksi=hapus&id=<?= $row['id']; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" style="text-align:center;">Data tidak ditemukan</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
