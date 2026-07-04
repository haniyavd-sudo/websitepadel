<?php
// =====================================================
// KONFIGURASI DATABASE - InfinityFree
// =====================================================
// Ganti nilai di bawah sesuai akun InfinityFree Anda:
// Login ke cpanel > MySQL Databases untuk info ini

define('DB_HOST', 'sql200.infinityfree.com'); // Ganti sesuai host InfinityFree kamu
define('DB_USER', 'if0_xxxxxxx');              // Ganti: username MySQL InfinityFree
define('DB_PASS', 'password_kamu');            // Ganti: password MySQL InfinityFree
define('DB_NAME', 'if0_xxxxxxx_padel');        // Ganti: nama database InfinityFree

define('APP_NAME', 'PadelBook - Booking Lapangan Padel');
define('APP_URL', '');  // Kosongkan jika di root public_html

// Timezone Indonesia
date_default_timezone_set('Asia/Jakarta');

// =====================================================
// Koneksi Database (MySQLi)
// =====================================================
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die('<div style="font-family:Arial;padding:30px;background:#fee;border:1px solid #f00;border-radius:8px;margin:20px;color:#c00;">
        <h2>&#10060; Koneksi Database Gagal</h2>
        <p><strong>Error:</strong> ' . htmlspecialchars($conn->connect_error) . '</p>
        <p>Pastikan konfigurasi DB_HOST, DB_USER, DB_PASS, DB_NAME di <code>config.php</code> sudah benar.</p>
    </div>');
}

// Set charset UTF-8
$conn->set_charset("utf8");

// =====================================================
// Helper Functions
// =====================================================

function generateKodeBooking($conn) {
    $tanggal = date('Ymd');
    $prefix  = 'BK-' . $tanggal . '-';
    $sql     = "SELECT kode_booking FROM booking WHERE kode_booking LIKE '$prefix%' ORDER BY id DESC LIMIT 1";
    $result  = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row     = $result->fetch_assoc();
        $last    = (int) substr($row['kode_booking'], -3);
        $new_num = str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $new_num = '001';
    }
    return $prefix . $new_num;
}

function formatRupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $t = explode('-', $tanggal);
    if (count($t) < 3) return $tanggal;
    return $t[2] . ' ' . $bulan[(int)$t[1]] . ' ' . $t[0];
}

// PERBAIKAN: sanitize TIDAK boleh pakai htmlspecialchars sebelum simpan ke DB
// htmlspecialchars hanya dipakai saat OUTPUT ke HTML
function sanitize($conn, $data) {
    return $conn->real_escape_string(trim($data));
}

function badgeStatus($status) {
    $badges = [
        'pending'      => '<span class="badge badge-warning">&#9203; Pending</span>',
        'dikonfirmasi' => '<span class="badge badge-success">&#9989; Dikonfirmasi</span>',
        'dibatalkan'   => '<span class="badge badge-danger">&#10060; Dibatalkan</span>',
        'selesai'      => '<span class="badge badge-secondary">&#127942; Selesai</span>',
    ];
    return $badges[$status] ?? '<span class="badge badge-secondary">' . htmlspecialchars($status) . '</span>';
}

function badgeLapangan($status) {
    if ($status === 'tersedia') {
        return '<span class="badge badge-success">&#9989; Tersedia</span>';
    }
    return '<span class="badge badge-danger">&#10060; Tidak Tersedia</span>';
}

function redirect($url, $msg = '', $type = 'success') {
    if ($msg) {
        // session sudah di-start di file masing-masing
        $_SESSION['flash_msg']  = $msg;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit();
}

function flashMessage() {
    if (isset($_SESSION['flash_msg'])) {
        $type = $_SESSION['flash_type'] ?? 'success';
        $icon = ($type === 'success') ? '&#9989;' : (($type === 'danger') ? '&#10060;' : '&#8505;');
        $msg  = htmlspecialchars($_SESSION['flash_msg']);
        unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
        echo "<div class='alert alert-{$type} alert-dismissible'>
                {$icon} {$msg}
                <button type='button' class='close-alert'>&times;</button>
              </div>";
    }
}
?>
