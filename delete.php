<?php
session_start();
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    $_SESSION['flash_msg']  = 'ID tidak valid.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: list.php'); exit();
}

$result = $conn->query("SELECT kode_booking FROM booking WHERE id=$id");
if (!$result || $result->num_rows === 0) {
    $_SESSION['flash_msg']  = 'Booking tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: list.php'); exit();
}
$data = $result->fetch_assoc();

if ($conn->query("DELETE FROM booking WHERE id=$id")) {
    $_SESSION['flash_msg']  = 'Booking "' . htmlspecialchars($data['kode_booking']) . '" berhasil dihapus.';
    $_SESSION['flash_type'] = 'success';
} else {
    $_SESSION['flash_msg']  = 'Gagal menghapus: ' . $conn->error;
    $_SESSION['flash_type'] = 'danger';
}
header('Location: list.php'); exit();
