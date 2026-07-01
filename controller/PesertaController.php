<?php
require_once __DIR__ . '/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'tambah' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];

    $id = trim($_POST['id']);
    $nama_peserta = trim($_POST['nama_peserta']);
    $email = trim($_POST['email']);
    $no_telepon = trim($_POST['no_telepon']);
    $nama_event = trim($_POST['nama_event']);
    $tanggal_event = $_POST['tanggal_event'];
    $status = $_POST['status'];

    if (empty($id) || !is_numeric($id)) {
        $errors[] = "ID harus berupa angka (NIM).";
    }
    if (empty($nama_peserta)) {
        $errors[] = "Nama peserta wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (empty($no_telepon)) {
        $errors[] = "Nomor telepon wajib diisi.";
    }
    if (empty($nama_event)) {
        $errors[] = "Nama event wajib diisi.";
    }

    $namaFile = null;
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'pdf'];
        $namaAsli = $_FILES['bukti_pembayaran']['name'];
        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, $ekstensiValid)) {
            $errors[] = "File bukti pembayaran harus berformat JPG, PNG, atau PDF.";
        } elseif ($_FILES['bukti_pembayaran']['size'] > 2000000) {
            $errors[] = "Ukuran file maksimal 2MB.";
        } else {
            $namaFile = "bukti_" . $id . "_" . time() . "." . $ekstensi;
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], __DIR__ . '/../uploads/' . $namaFile);
        }
    }

    if (empty($errors)) {
        $peserta->id = $id;
        $peserta->nama_peserta = $nama_peserta;
        $peserta->email = $email;
        $peserta->no_telepon = $no_telepon;
        $peserta->nama_event = $nama_event;
        $peserta->tanggal_event = $tanggal_event;
        $peserta->status = $status;
        $peserta->bukti_pembayaran = $namaFile;

        $peserta->create();
        $_SESSION['pesan'] = "Data peserta berhasil ditambahkan.";
        header("Location: ../view/peserta_list.php");
        exit;
    } else {
        $_SESSION['pesan'] = implode(" ", $errors);
        header("Location: ../view/peserta_form.php");
        exit;
    }
}

if ($aksi == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $errors = [];

    $nama_peserta = trim($_POST['nama_peserta']);
    $email = trim($_POST['email']);
    $no_telepon = trim($_POST['no_telepon']);
    $nama_event = trim($_POST['nama_event']);
    $tanggal_event = $_POST['tanggal_event'];
    $status = $_POST['status'];

    if (empty($nama_peserta)) {
        $errors[] = "Nama peserta wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    $dataLama = $peserta->getById($id);
    $namaFile = $dataLama['bukti_pembayaran'];

    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'pdf'];
        $namaAsli = $_FILES['bukti_pembayaran']['name'];
        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, $ekstensiValid)) {
            $errors[] = "File bukti pembayaran harus berformat JPG, PNG, atau PDF.";
        } elseif ($_FILES['bukti_pembayaran']['size'] > 2000000) {
            $errors[] = "Ukuran file maksimal 2MB.";
        } else {
            $namaFile = "bukti_" . $id . "_" . time() . "." . $ekstensi;
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], __DIR__ . '/../uploads/' . $namaFile);
        }
    }

    if (empty($errors)) {
        $peserta->id = $id;
        $peserta->nama_peserta = $nama_peserta;
        $peserta->email = $email;
        $peserta->no_telepon = $no_telepon;
        $peserta->nama_event = $nama_event;
        $peserta->tanggal_event = $tanggal_event;
        $peserta->status = $status;
        $peserta->bukti_pembayaran = $namaFile;

        $peserta->update();
        $_SESSION['pesan'] = "Data peserta berhasil diperbarui.";
        header("Location: ../view/peserta_list.php");
        exit;
    } else {
        $_SESSION['pesan'] = implode(" ", $errors);
        header("Location: ../view/peserta_form.php?id=" . $id);
        exit;
    }
}

if ($aksi == 'hapus') {
    $id = $_GET['id'];
    $peserta->delete($id);
    $_SESSION['pesan'] = "Data peserta berhasil dihapus.";
    header("Location: ../view/peserta_list.php");
    exit;
}
