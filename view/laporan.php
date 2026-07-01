<?php
require_once __DIR__ . '/../controller/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$data = $peserta->getAll()->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan - Pendaftaran Event</title>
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
            <h2>Laporan Data Pendaftaran Event</h2>
            <div>
                <a href="../controller/LaporanController.php?tipe=pdf" class="btn btn-danger">Export PDF</a>
                <a href="../controller/LaporanController.php?tipe=excel" class="btn">Export Excel</a>
            </div>
        </div>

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
                </tr>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['nama_peserta']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['no_telepon']); ?></td>
                    <td><?= htmlspecialchars($row['nama_event']); ?></td>
                    <td><?= $row['tanggal_event']; ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
