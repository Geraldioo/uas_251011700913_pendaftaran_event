<?php
require_once __DIR__ . '/../controller/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$semuaData = $peserta->getAll()->fetchAll(PDO::FETCH_ASSOC);
$totalPeserta = count($semuaData);

$totalDiterima = 0;
$totalMenunggu = 0;
$totalDitolak = 0;
foreach ($semuaData as $row) {
    if ($row['status'] == 'Diterima') $totalDiterima++;
    if ($row['status'] == 'Menunggu') $totalMenunggu++;
    if ($row['status'] == 'Ditolak') $totalDitolak++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Pendaftaran Event</title>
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
            <h2>Dashboard</h2>
        </div>

        <div style="display:flex; gap:15px; margin-bottom:20px;">
            <div class="card-box" style="flex:1;">
                <h3><?= $totalPeserta; ?></h3>
                <p>Total Pendaftar</p>
            </div>
            <div class="card-box" style="flex:1;">
                <h3><?= $totalDiterima; ?></h3>
                <p>Diterima</p>
            </div>
            <div class="card-box" style="flex:1;">
                <h3><?= $totalMenunggu; ?></h3>
                <p>Menunggu</p>
            </div>
            <div class="card-box" style="flex:1;">
                <h3><?= $totalDitolak; ?></h3>
                <p>Ditolak</p>
            </div>
        </div>

        <div class="card-box">
            <h3>Data Pendaftar Terbaru</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama Peserta</th>
                    <th>Nama Event</th>
                    <th>Status</th>
                </tr>
                <?php foreach (array_slice($semuaData, 0, 5) as $row): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['nama_peserta']); ?></td>
                    <td><?= htmlspecialchars($row['nama_event']); ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
