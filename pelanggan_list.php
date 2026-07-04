<?php
session_start();
require_once 'config.php';
$page_title = 'Daftar Pelanggan';

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';

$where = "WHERE 1=1";
if ($search) $where .= " AND (nama LIKE '%$search%' OR no_hp LIKE '%$search%')";

$result = $conn->query("SELECT * FROM pelanggan $where ORDER BY nama");

include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">👥 Daftar Pelanggan</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / Pelanggan</div>
    </div>
    <a href="pelanggan_add.php" class="btn btn-primary">➕ Tambah Pelanggan</a>
</div>

<div class="card">
    <div class="card-header">📋 Data Pelanggan (<?= $result->num_rows ?> data)</div>
    <div class="card-body">

        <!-- Filter -->
        <form method="GET" class="search-bar" style="flex-wrap:wrap;gap:10px;">
            <input type="text" class="form-control" name="search"
                   placeholder="🔍 Cari nama atau no HP..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search): ?>
            <a href="pelanggan_list.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = $result->fetch_assoc()): ?>
                    <tr class="searchable">
                        <td data-label="#"><?= $no++ ?></td>
                        <td data-label="Nama"><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td data-label="No. HP"><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td data-label="Email"><?= htmlspecialchars($row['email'] ?: '-') ?></td>
                        <td data-label="Alamat"><?= htmlspecialchars($row['alamat'] ?: '-') ?></td>
                        <td data-label="Aksi">
                            <div class="btn-group">
                                <a href="pelanggan_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                <button class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('pelanggan_delete.php?id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama']) ?>')">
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
            <div class="empty-icon">👥</div>
            <h3>Belum Ada Pelanggan</h3>
            <p>Tambahkan pelanggan pertama sekarang!</p>
            <a href="pelanggan_add.php" class="btn btn-primary">➕ Tambah Pelanggan</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">Hapus Pelanggan</div>
        <p class="modal-msg" id="deleteMsg"></p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
            <a href="#" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
