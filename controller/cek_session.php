<?php
// File ini dipanggil di setiap halaman yang butuh login (session management)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../view/login.php");
    exit;
}
