<?php
session_start();
require_once 'config.php';
$page_title = 'Edit Lapangan';

$id   = intval($_GET['id'] ?? 0);
$data = $conn->query("SELECT * FROM lapangan WHERE id=$id")->fetch_assoc();
if (!$data) redirect('lapangan_list.php', 'Lapangan tidak ditemukan.', 'danger');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lapangan = sanitize($conn, $_POST['nama_lapangan'] ?? '');
    $jenis         = sanitize($conn, $_POST['jenis'] ?? '');
    $harga_per_jam = floatval($_POST['harga_per_jam'] ?? 0);
    $status        = sanitize($conn, $_POST['status'] ?? 'tersedia');
    $fasilitas     = sanitize($conn, $_POST['fasilitas'] ?? '');

    if (!$nama_lapangan) $errors[] = 'Nama lapangan wajib diisi.';
    if (!in_array($jenis, ['indoor', 'outdoor'])) $errors[] = 'Jenis lapangan wajib dipilih.';
    if ($harga_per_jam <= 0) $errors[] = 'Harga per jam tidak valid.';

    if (empty($errors)) {
        $sql = "UPDATE lapangan SET
                    nama_lapangan='$nama_lapangan', jenis='$jenis',
                    harga_per_jam=$harga_per_jam, status='$status', fasilitas='$fasilitas'
                WHERE id=$id";
        if ($conn->query($sql)) {
            redirect('lapangan_list.php', 'Lapangan berhasil diperbarui! ✅');
        } else {
            $errors[] = 'Gagal memperbarui: ' . $conn->error;
        }
    }
}

$d = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $data;
include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">✏️ Edit Lapangan</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="lapangan_list.php">Lapangan</a> / Edit</div>
    </div>
    <a href="lapangan_list.php" class="btn btn-secondary">← Kembali</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <div><strong>❌ Terdapat kesalahan:</strong><ul style="margin:6px 0 0 16px;">
        <?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?>
    </ul></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">🏟️ Edit Lapangan — <?= htmlspecialchars($data['nama_lapangan']) ?></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lapangan <span class="required">*</span></label>
                    <input type="text" name="nama_lapangan" class="form-control"
                           value="<?= htmlspecialchars($d['nama_lapangan']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis <span class="required">*</span></label>
                    <select name="jenis" class="form-control" required>
                        <option value="indoor" <?= $d['jenis'] === 'indoor' ? 'selected' : '' ?>>🏢 Indoor</option>
                        <option value="outdoor" <?= $d['jenis'] === 'outdoor' ? 'selected' : '' ?>>☀️ Outdoor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga per Jam (Rp) <span class="required">*</span></label>
                    <input type="number" name="harga_per_jam" class="form-control" min="0"
                           value="<?= htmlspecialchars($d['harga_per_jam']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="tersedia" <?= $d['status'] === 'tersedia' ? 'selected' : '' ?>>✅ Tersedia</option>
                        <option value="tidak_tersedia" <?= $d['status'] === 'tidak_tersedia' ? 'selected' : '' ?>>❌ Tidak Tersedia</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Fasilitas</label>
                <textarea name="fasilitas" class="form-control" rows="3"><?= htmlspecialchars($d['fasilitas'] ?? '') ?></textarea>
            </div>

            <hr class="divider">
            <div class="btn-group">
                <button type="submit" class="btn btn-warning btn-lg">💾 Perbarui Lapangan</button>
                <a href="lapangan_list.php" class="btn btn-secondary btn-lg">❌ Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
