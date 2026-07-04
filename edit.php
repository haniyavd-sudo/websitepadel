<?php
session_start();
require_once 'config.php';
$page_title = 'Edit Booking';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    $_SESSION['flash_msg']  = 'ID tidak valid.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: list.php'); exit();
}

$result = $conn->query("SELECT * FROM booking WHERE id=$id");
if (!$result || $result->num_rows === 0) {
    $_SESSION['flash_msg']  = 'Booking tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: list.php'); exit();
}
$data = $result->fetch_assoc();

$lapangans     = $conn->query("SELECT * FROM lapangan ORDER BY nama_lapangan");
$pelangganList = $conn->query("SELECT * FROM pelanggan ORDER BY nama");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelanggan_id = intval($_POST['pelanggan_id'] ?? 0);
    $lapangan_id  = intval($_POST['lapangan_id']  ?? 0);
    $tanggal      = sanitize($conn, $_POST['tanggal_main'] ?? '');
    $jam_mulai    = sanitize($conn, $_POST['jam_mulai']    ?? '');
    $jam_selesai  = sanitize($conn, $_POST['jam_selesai']  ?? '');
    $status       = sanitize($conn, $_POST['status']       ?? 'pending');
    $catatan      = sanitize($conn, $_POST['catatan']      ?? '');
    $total_bayar  = floatval($_POST['total_bayar'] ?? 0);
    $durasi       = intval($_POST['durasi_jam']    ?? 0);

    if (!$pelanggan_id)                       $errors[] = 'Pilih pelanggan.';
    if (!$lapangan_id)                        $errors[] = 'Pilih lapangan.';
    if (!$tanggal)                            $errors[] = 'Tanggal main wajib diisi.';
    if (!$jam_mulai || !$jam_selesai)         $errors[] = 'Jam mulai dan selesai wajib diisi.';
    if ($jam_selesai <= $jam_mulai)           $errors[] = 'Jam selesai harus setelah jam mulai.';

    if (empty($errors)) {
        $cek = $conn->query("
            SELECT id FROM booking
            WHERE lapangan_id=$lapangan_id AND tanggal_main='$tanggal'
              AND id != $id AND status NOT IN ('dibatalkan')
              AND (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
        ");
        if ($cek && $cek->num_rows > 0) {
            $errors[] = 'Jadwal bentrok! Lapangan sudah dibooking pada waktu tersebut.';
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE booking SET
                    pelanggan_id=$pelanggan_id, lapangan_id=$lapangan_id,
                    tanggal_main='$tanggal', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai',
                    durasi_jam=$durasi, total_bayar=$total_bayar, status='$status', catatan='$catatan'
                WHERE id=$id";
        if ($conn->query($sql)) {
            $_SESSION['flash_msg']  = 'Booking berhasil diperbarui!';
            $_SESSION['flash_type'] = 'success';
            header("Location: view.php?id=$id"); exit();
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
        <h1 class="page-title">&#9999; Edit Booking</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="list.php">Booking</a> / Edit</div>
    </div>
    <a href="list.php" class="btn btn-secondary">&larr; Kembali</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <div><strong>&#10060; Terdapat kesalahan:</strong>
        <ul style="margin:6px 0 0 16px;">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">&#128197; Edit Booking &mdash; <?= htmlspecialchars($data['kode_booking']) ?></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Pelanggan <span class="required">*</span></label>
                    <select name="pelanggan_id" class="form-control" required>
                        <?php while($p = $pelangganList->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>" <?= ($d['pelanggan_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lapangan <span class="required">*</span></label>
                    <select name="lapangan_id" id="lapangan_id" class="form-control" required>
                        <?php while($l = $lapangans->fetch_assoc()): ?>
                        <option value="<?= $l['id'] ?>"
                            data-harga="<?= $l['harga_per_jam'] ?>"
                            <?= ($d['lapangan_id'] == $l['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l['nama_lapangan']) ?> &mdash; <?= formatRupiah($l['harga_per_jam']) ?>/jam
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Main <span class="required">*</span></label>
                    <input type="date" name="tanggal_main" class="form-control"
                           value="<?= htmlspecialchars($d['tanggal_main']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Mulai <span class="required">*</span></label>
                    <select name="jam_mulai" id="jam_mulai" class="form-control" required>
                        <?php for($h=6; $h<=22; $h++):
                            $val = sprintf('%02d:00', $h); ?>
                        <option value="<?= $val ?>" <?= (substr($d['jam_mulai'],0,5) == $val) ? 'selected' : '' ?>><?= $val ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jam Selesai <span class="required">*</span></label>
                    <select name="jam_selesai" id="jam_selesai" class="form-control" required>
                        <?php for($h=7; $h<=23; $h++):
                            $val = sprintf('%02d:00', $h); ?>
                        <option value="<?= $val ?>" <?= (substr($d['jam_selesai'],0,5) == $val) ? 'selected' : '' ?>><?= $val ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach(['pending'=>'Pending','dikonfirmasi'=>'Dikonfirmasi','dibatalkan'=>'Dibatalkan','selesai'=>'Selesai'] as $val=>$lbl): ?>
                        <option value="<?= $val ?>" <?= ($d['status'] === $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="alert alert-info" id="harga_display" style="margin-bottom:16px;">
                &#128161; Ubah lapangan/jam untuk recalculate total
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Durasi (Jam)</label>
                    <input type="number" name="durasi_jam" id="durasi_jam" class="form-control" readonly
                           value="<?= $d['durasi_jam'] ?>">
                </div>
                <div class="form-group">
                    <label>Total Bayar (Rp)</label>
                    <input type="number" name="total_bayar" id="total_bayar" class="form-control"
                           value="<?= $d['total_bayar'] ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control" rows="3"><?= htmlspecialchars($d['catatan'] ?? '') ?></textarea>
            </div>

            <hr class="divider">
            <div class="btn-group">
                <button type="submit" class="btn btn-warning btn-lg">&#128190; Perbarui Booking</button>
                <a href="view.php?id=<?= $id ?>" class="btn btn-secondary btn-lg">&#10060; Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
