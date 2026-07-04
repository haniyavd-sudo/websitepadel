<?php
session_start();
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    $_SESSION['flash_msg']  = 'ID tidak valid.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: lapangan_list.php'); exit();
}

$result = $conn->query("SELECT nama_lapangan FROM lapangan WHERE id=$id");
if (!$result || $result->num_rows === 0) {
    $_SESSION['flash_msg']  = 'Lapangan tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: lapangan_list.php'); exit();
}
$data = $result->fetch_assoc();

$cekBooking = $conn->query("SELECT id FROM booking WHERE lapangan_id=$id LIMIT 1");
if ($cekBooking && $cekBooking->num_rows > 0) {
    $_SESSION['flash_msg']  = 'Lapangan "' . htmlspecialchars($data['nama_lapangan']) . '" tidak bisa dihapus karena masih memiliki data booking.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: lapangan_list.php'); exit();
}

if ($conn->query("DELETE FROM lapangan WHERE id=$id")) {
    $_SESSION['flash_msg']  = 'Lapangan "' . htmlspecialchars($data['nama_lapangan']) . '" berhasil dihapus.';
    $_SESSION['flash_type'] = 'success';
} else {
    $_SESSION['flash_msg']  = 'Gagal menghapus: ' . $conn->error;
    $_SESSION['flash_type'] = 'danger';
}
header('Location: lapangan_list.php'); exit();
