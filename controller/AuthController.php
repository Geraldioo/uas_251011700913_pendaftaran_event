<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/User.php';

$database = new Database();
$db = $database->connect();
$user = new User($db);

$aksi = $_GET['aksi'] ?? '';

// Proses REGISTRASI
if ($aksi == 'register' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if (empty($username) || empty($nama_lengkap) || empty($password)) {
        $_SESSION['pesan'] = "Semua field wajib diisi!";
        header("Location: ../view/register.php");
        exit;
    }

    if ($password !== $konfirmasi) {
        $_SESSION['pesan'] = "Konfirmasi password tidak sama!";
        header("Location: ../view/register.php");
        exit;
    }

    if ($user->cekUsername($username)) {
        $_SESSION['pesan'] = "Username sudah digunakan, silakan pilih username lain!";
        header("Location: ../view/register.php");
        exit;
    }

    $user->username = $username;
    $user->nama_lengkap = $nama_lengkap;
    $user->password = $password;

    if ($user->register()) {
        $_SESSION['pesan'] = "Registrasi berhasil, silakan login!";
        header("Location: ../view/login.php");
    } else {
        $_SESSION['pesan'] = "Registrasi gagal, coba lagi!";
        header("Location: ../view/register.php");
    }
    exit;
}

// Proses LOGIN
if ($aksi == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $data = $user->login($username, $password);

    if ($data) {
        // Simpan data user ke session
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        header("Location: ../view/dashboard.php");
    } else {
        $_SESSION['pesan'] = "Username atau password salah!";
        header("Location: ../view/login.php");
    }
    exit;
}

// Proses LOGOUT
if ($aksi == 'logout') {
    session_unset();
    session_destroy();
    header("Location: ../view/login.php");
    exit;
}
