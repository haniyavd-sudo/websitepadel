<?php
session_start();
require_once 'config.php';
$page_title = 'Daftar Lapangan';

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$jenis  = isset($_GET['jenis'])  ? sanitize($conn, $_GET['jenis'])  : '';

$where = "WHERE 1=1";
if ($search) $where .= " AND nama_lapangan LIKE '%$search%'";
if ($jenis)  $where .= " AND jenis='$jenis'";

$result = $conn->query("SELECT * FROM lapangan $where ORDER BY nama_lapangan");

include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">🏟️ Daftar Lapangan</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / Lapangan</div>
    </div>
    <a href="lapangan_add.php" class="btn btn-primary">➕ Tambah Lapangan</a>
</div>

<div class="card">
    <div class="card-header">📋 Data Lapangan (<?= $result->num_rows ?> data)</div>
    <div class="card-body">

        <!-- Filter -->
        <form method="GET" class="search-bar" style="flex-wrap:wrap;gap:10px;">
            <input type="text" class="form-control" name="search"
                   placeholder="🔍 Cari nama lapangan..." value="<?= htmlspecialchars($search) ?>">
            <select name="jenis" class="form-control" style="max-width:180px;">
                <option value="">Semua Jenis</option>
                <option value="indoor" <?= $jenis==='indoor' ? 'selected' : '' ?>>🏢 Indoor</option>
                <option value="outdoor" <?= $jenis==='outdoor' ? 'selected' : '' ?>>☀️ Outdoor</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search || $jenis): ?>
            <a href="lapangan_list.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Harga/Jam</th>
                        <th>Status</th>
                        <th>Fasilitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = $result->fetch_assoc()): ?>
                    <tr class="searchable">
                        <td data-label="#"><?= $no++ ?></td>
                        <td data-label="Nama"><strong><?= htmlspecialchars($row['nama_lapangan']) ?></strong></td>
                        <td data-label="Jenis"><?= $row['jenis'] === 'indoor' ? '🏢 Indoor' : '☀️ Outdoor' ?></td>
                        <td data-label="Harga"><?= formatRupiah($row['harga_per_jam']) ?></td>
                        <td data-label="Status"><?= badgeLapangan($row['status']) ?></td>
                        <td data-label="Fasilitas"><?= htmlspecialchars($row['fasilitas'] ?: '-') ?></td>
                        <td data-label="Aksi">
                            <div class="btn-group">
                                <a href="lapangan_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                <button class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('lapangan_delete.php?id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_lapangan']) ?>')">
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
            <div class="empty-icon">🏟️</div>
            <h3>Belum Ada Lapangan</h3>
            <p>Tambahkan lapangan pertama sekarang!</p>
            <a href="lapangan_add.php" class="btn btn-primary">➕ Tambah Lapangan</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">Hapus Lapangan</div>
        <p class="modal-msg" id="deleteMsg"></p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
            <a href="#" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
