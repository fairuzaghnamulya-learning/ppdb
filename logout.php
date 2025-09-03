<?php
// Perbaiki logout dengan memastikan session dimulai dengan benar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua data session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Redirect ke halaman utama
header('Location: index.php');
exit;
?>