<?php
// secure/profile.php
session_start();

// Simulasi user login
if (!isset($_SESSION['user_id'])) {
    // User belum login redirect ke login atau tampilkan error
    die("Akses ditolak, silakan login.");
}

$user_id = $_GET['id'] ?? '';
if ($user_id != $_SESSION['user_id']) {
    die("Akses ditolak, Anda tidak berhak melihat profil ini.");
}

echo "Profil user dengan ID: $user_id (versi aman)";
?>
