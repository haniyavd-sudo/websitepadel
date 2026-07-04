<?php
session_start();
require_once 'config.php';
$page_title = 'Daftar Booking';

$search  = isset($_GET['search'])  ? sanitize($conn, $_GET['search'])  : '';
$status  = isset($_GET['status'])  ? sanitize($conn, $_GET['status'])  : '';
$tanggal = isset($_GET['tanggal']) ? sanitize($conn, $_GET['tanggal']) : '';

$where = "WHERE 1=1";
if ($search)  $where .= " AND (b.kode_booking LIKE '%$search%' OR p.nama LIKE '%$search%' OR l.nama_lapangan LIKE '%$search%')";
if ($status)  $where .= " AND b.status='$status'";
if ($tanggal) $where .= " AND b.tanggal_main='$tanggal'";

$result = $conn->query("
    SELECT b.*, p.nama AS nama_pelanggan, p.no_hp, l.nama_lapangan
    FROM booking b
    JOIN pelanggan p ON b.pelanggan_id = p.id
    JOIN lapangan l ON b.lapangan_id = l.id
    $where
    ORDER BY b.created_at DESC
");

include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">📅 Daftar Booking</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / Booking</div>
    </div>
    <a href="add.php" class="btn btn-primary">➕ Buat Booking</a>
</div>

<div class="card">
    <div class="card-header">📋 Data Booking (<?= $result->num_rows ?> data)</div>
    <div class="card-body">

        <!-- Filter -->
        <form method="GET" class="search-bar" style="flex-wrap:wrap;gap:10px;">
            <input type="text" class="form-control" name="search"
                   placeholder="🔍 Cari kode, nama, lapangan..." value="<?= htmlspecialchars($search) ?>">
            <select name="status" class="form-control" style="max-width:180px;">
                <option value="">Semua Status</option>
                <option value="pending" <?= $status==='pending' ? 'selected' : '' ?>>⏳ Pending</option>
                <option value="dikonfirmasi" <?= $status==='dikonfirmasi' ? 'selected' : '' ?>>✅ Dikonfirmasi</option>
                <option value="selesai" <?= $status==='selesai' ? 'selected' : '' ?>>🏆 Selesai</option>
                <option value="dibatalkan" <?= $status==='dibatalkan' ? 'selected' : '' ?>>❌ Dibatalkan</option>
            </select>
            <input type="date" name="tanggal" class="form-control" style="max-width:160px;" value="<?= $tanggal ?>">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search || $status || $tanggal): ?>
            <a href="list.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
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
                    <?php $no=1; while($row = $result->fetch_assoc()): ?>
                    <tr class="searchable">
                        <td data-label="#"><?= $no++ ?></td>
                        <td data-label="Kode"><strong><?= htmlspecialchars($row['kode_booking']) ?></strong></td>
                        <td data-label="Pelanggan">
                            <?= htmlspecialchars($row['nama_pelanggan']) ?>
                            <br><small style="color:#888;"><?= htmlspecialchars($row['no_hp']) ?></small>
                        </td>
                        <td data-label="Lapangan"><?= htmlspecialchars($row['nama_lapangan']) ?></td>
                        <td data-label="Tanggal"><?= formatTanggal($row['tanggal_main']) ?></td>
                        <td data-label="Waktu">
                            <?= substr($row['jam_mulai'],0,5) ?> – <?= substr($row['jam_selesai'],0,5) ?>
                            <br><small style="color:#888;">(<?= $row['durasi_jam'] ?> jam)</small>
                        </td>
                        <td data-label="Total"><strong><?= formatRupiah($row['total_bayar']) ?></strong></td>
                        <td data-label="Status"><?= badgeStatus($row['status']) ?></td>
                        <td data-label="Aksi">
                            <div class="btn-group">
                                <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">👁️</a>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                <button class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('delete.php?id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['kode_booking']) ?>')">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <h3>Belum Ada Booking</h3>
            <p>Buat booking pertama sekarang!</p>
            <a href="add.php" class="btn btn-primary">➕ Buat Booking</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">Hapus Booking</div>
        <p class="modal-msg" id="deleteMsg"></p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
            <a href="#" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
