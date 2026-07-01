<?php
require_once __DIR__ . '/../controller/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$editMode = false;
$data = [
    'id' => '', 'nama_peserta' => '', 'email' => '', 'no_telepon' => '',
    'nama_event' => '', 'tanggal_event' => '', 'status' => 'Menunggu'
];

if (isset($_GET['id'])) {
    $editMode = true;
    $data = $peserta->getById($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $editMode ? 'Edit' : 'Tambah'; ?> Peserta - Pendaftaran Event</title>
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
            <h2><?= $editMode ? 'Edit Data Peserta' : 'Tambah Peserta Baru'; ?></h2>
        </div>

        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert"><?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?></div>
        <?php endif; ?>

        <div class="card-box" style="max-width:600px;">
            <form action="../controller/PesertaController.php?aksi=<?= $editMode ? 'edit' : 'tambah'; ?>"
                  method="POST" enctype="multipart/form-data">

                <?php if ($editMode): ?>
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <div class="form-group">
                        <label>ID (NIM)</label>
                        <input type="text" value="<?= $data['id']; ?>" disabled>
                    </div>
                <?php else: ?>
                    <div class="form-group">
                        <label>ID (NIM)</label>
                        <input type="text" name="id" required>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Nama Peserta</label>
                    <input type="text" name="nama_peserta" value="<?= htmlspecialchars($data['nama_peserta']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($data['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Event</label>
                    <input type="text" name="nama_event" value="<?= htmlspecialchars($data['nama_event']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Event</label>
                    <input type="date" name="tanggal_event" value="<?= $data['tanggal_event']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="Diterima" <?= $data['status'] == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                        <option value="Ditolak" <?= $data['status'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bukti Pembayaran (JPG/PNG/PDF, maks 2MB)</label>
                    <input type="file" name="bukti_pembayaran">
                </div>

                <button type="submit" class="btn">Simpan</button>
                <a href="peserta_list.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
