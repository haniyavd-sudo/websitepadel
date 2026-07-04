<?php
session_start();
require_once 'config.php';
$page_title = 'Dashboard';

// ===== Statistik =====
$stat_lapangan  = $conn->query("SELECT COUNT(*) as total FROM lapangan WHERE status='tersedia'")->fetch_assoc()['total'];
$stat_booking   = $conn->query("SELECT COUNT(*) as total FROM booking WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['total'];
$stat_pelanggan = $conn->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];
$stat_pendapatan = $conn->query("SELECT COALESCE(SUM(total_bayar),0) as total FROM booking WHERE status='selesai' AND MONTH(tanggal_main)=MONTH(NOW())")->fetch_assoc()['total'];

// ===== Booking Terbaru (5 data) =====
$booking_terbaru = $conn->query("
    SELECT b.*, p.nama AS nama_pelanggan, l.nama_lapangan
    FROM booking b
    JOIN pelanggan p ON b.pelanggan_id = p.id
    JOIN lapangan l ON b.lapangan_id = l.id
    ORDER BY b.created_at DESC
    LIMIT 5
");

// ===== Lapangan Tersedia =====
$lapangan_tersedia = $conn->query("SELECT * FROM lapangan WHERE status='tersedia' LIMIT 4");

include 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">🏠 Dashboard</h1>
        <div class="breadcrumb">Selamat datang di sistem booking lapangan padel!</div>
    </div>
    <a href="add.php" class="btn btn-accent btn-lg">➕ Buat Booking Baru</a>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon">🏟️</div>
        <div class="stat-info">
            <h3><?= $stat_lapangan ?></h3>
            <p>Lapangan Tersedia</p>
        </div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon">📅</div>
        <div class="stat-info">
            <h3><?= $stat_booking ?></h3>
            <p>Booking Hari Ini</p>
        </div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <h3><?= $stat_pelanggan ?></h3>
            <p>Total Pelanggan</p>
        </div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
            <h3 style="font-size:1.2rem"><?= formatRupiah($stat_pendapatan) ?></h3>
            <p>Pendapatan Bulan Ini</p>
        </div>
    </div>
</div>

<!-- Grid 2 kolom -->
<div class="form-grid" style="gap:24px;">

    <!-- Booking Terbaru -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            📅 Booking Terbaru
            <a href="list.php" class="btn btn-accent btn-sm" style="margin-left:auto;">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if ($booking_terbaru->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($b = $booking_terbaru->fetch_assoc()): ?>
                        <tr>
                            <td data-label="Kode"><strong><?= htmlspecialchars($b['kode_booking']) ?></strong></td>
                            <td data-label="Pelanggan"><?= htmlspecialchars($b['nama_pelanggan']) ?></td>
                            <td data-label="Lapangan"><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                            <td data-label="Tanggal"><?= formatTanggal($b['tanggal_main']) ?></td>
                            <td data-label="Waktu"><?= substr($b['jam_mulai'],0,5) ?> - <?= substr($b['jam_selesai'],0,5) ?></td>
                            <td data-label="Total"><strong><?= formatRupiah($b['total_bayar']) ?></strong></td>
                            <td data-label="Status"><?= badgeStatus($b['status']) ?></td>
                            <td data-label="Aksi">
                                <a href="view.php?id=<?= $b['id'] ?>" class="btn btn-info btn-sm">👁️</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📅</div>
                <p>Belum ada booking</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Lapangan Tersedia -->
<div class="card" style="margin-top:24px;">
    <div class="card-header">
        🏟️ Lapangan Tersedia
        <a href="lapangan_list.php" class="btn btn-accent btn-sm" style="margin-left:auto;">Kelola Lapangan</a>
    </div>
    <div class="card-body">
        <div class="stats-grid">
            <?php if ($lapangan_tersedia->num_rows > 0):
                while($l = $lapangan_tersedia->fetch_assoc()): ?>
            <div class="stat-card green" style="flex-direction:column;align-items:flex-start;gap:8px;">
                <div style="display:flex;justify-content:space-between;width:100%;align-items:center;">
                    <span style="font-size:1.5rem;"><?= $l['jenis']==='indoor' ? '🏢' : '☀️' ?></span>
                    <?= badgeLapangan($l['status']) ?>
                </div>
                <div>
                    <strong><?= htmlspecialchars($l['nama_lapangan']) ?></strong><br>
                    <small style="color:#666;"><?= strtoupper($l['jenis']) ?></small>
                </div>
                <div style="font-size:1.1rem;font-weight:700;color:var(--primary);">
                    <?= formatRupiah($l['harga_per_jam']) ?>/jam
                </div>
                <a href="add.php?lapangan_id=<?= $l['id'] ?>" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Book Sekarang</a>
            </div>
            <?php endwhile; else: ?>
            <div class="empty-state"><p>Tidak ada lapangan tersedia</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">Konfirmasi Hapus</div>
        <p class="modal-msg" id="deleteMsg"></p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
            <a href="#" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
