<?php
session_start();
require_once 'config.php';
$page_title = 'Buat Booking';

// Data untuk dropdown
$lapangans = $conn->query("SELECT * FROM lapangan WHERE status='tersedia' ORDER BY nama_lapangan");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelanggan_nama   = sanitize($conn, $_POST['pelanggan_nama'] ?? '');
    $pelanggan_no_hp  = sanitize($conn, $_POST['pelanggan_no_hp'] ?? '');
    $pelanggan_email  = sanitize($conn, $_POST['pelanggan_email'] ?? '');
    $pelanggan_alamat = sanitize($conn, $_POST['pelanggan_alamat'] ?? '');
    $lapangan_id  = intval($_POST['lapangan_id']  ?? 0);
    $tanggal      = sanitize($conn, $_POST['tanggal_main'] ?? '');
    $jam_mulai    = sanitize($conn, $_POST['jam_mulai']    ?? '');
    $jam_selesai  = sanitize($conn, $_POST['jam_selesai']  ?? '');
    $catatan      = sanitize($conn, $_POST['catatan']      ?? '');
    $total_bayar  = floatval($_POST['total_bayar'] ?? 0);
    $durasi       = intval($_POST['durasi_jam']   ?? 0);

    if (!$pelanggan_nama)  $errors[] = 'Nama pelanggan wajib diisi.';
    if (!$pelanggan_no_hp) $errors[] = 'No. HP pelanggan wajib diisi.';
    if (!$lapangan_id)     $errors[] = 'Pilih lapangan.';
    if (!$tanggal)         $errors[] = 'Tanggal main wajib diisi.';
    if (!$jam_mulai)       $errors[] = 'Jam mulai wajib diisi.';
    if (!$jam_selesai)     $errors[] = 'Jam selesai wajib diisi.';
    if ($jam_selesai <= $jam_mulai) $errors[] = 'Jam selesai harus setelah jam mulai.';
    if ($total_bayar <= 0) $errors[] = 'Total bayar tidak valid.';

    // Cek jadwal bentrok
    if (empty($errors)) {
        $cek = $conn->query("
            SELECT id FROM booking
            WHERE lapangan_id=$lapangan_id
              AND tanggal_main='$tanggal'
              AND status NOT IN ('dibatalkan')
              AND (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
        ");
        if ($cek && $cek->num_rows > 0) {
            $errors[] = 'Jadwal bentrok! Lapangan sudah dibooking pada waktu tersebut.';
        }
    }

    // PERBAIKAN: Cari pelanggan berdasarkan nama + no_hp agar tidak duplikat
    if (empty($errors)) {
        $cekPelanggan = $conn->query("SELECT id FROM pelanggan WHERE nama='$pelanggan_nama' AND no_hp='$pelanggan_no_hp' LIMIT 1");
        if ($cekPelanggan && $cekPelanggan->num_rows > 0) {
            $pelanggan_id = $cekPelanggan->fetch_assoc()['id'];
        } else {
            $email_val = $pelanggan_email ? "'$pelanggan_email'" : 'NULL';
            $conn->query("INSERT INTO pelanggan (nama, no_hp, email, alamat) VALUES ('$pelanggan_nama', '$pelanggan_no_hp', $email_val, '$pelanggan_alamat')");
            $pelanggan_id = $conn->insert_id;
            if (!$pelanggan_id) {
                $errors[] = 'Gagal menyimpan data pelanggan: ' . $conn->error;
            }
        }
    }

    if (empty($errors)) {
        $kode = generateKodeBooking($conn);
        $sql  = "INSERT INTO booking
                    (kode_booking, pelanggan_id, lapangan_id, tanggal_main, jam_mulai, jam_selesai, durasi_jam, total_bayar, catatan)
                VALUES
                    ('$kode', $pelanggan_id, $lapangan_id, '$tanggal', '$jam_mulai', '$jam_selesai', $durasi, $total_bayar, '$catatan')";
        if ($conn->query($sql)) {
            $new_id = $conn->insert_id;
            $_SESSION['flash_msg']  = "Booking $kode berhasil dibuat!";
            $_SESSION['flash_type'] = 'success';
            header("Location: view.php?id=$new_id");
            exit();
        } else {
            $errors[] = 'Gagal menyimpan booking: ' . $conn->error;
        }
    }
}

$pre_lapangan = intval($_GET['lapangan_id'] ?? 0);
include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">&#10133; Buat Booking</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="list.php">Booking</a> / Buat Baru</div>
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
    <div class="card-header">&#128197; Form Booking Lapangan</div>
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Pelanggan <span class="required">*</span></label>
                    <input type="text" name="pelanggan_nama" class="form-control"
                           placeholder="Ketik nama pelanggan..."
                           value="<?= htmlspecialchars($_POST['pelanggan_nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>No. HP <span class="required">*</span></label>
                    <input type="text" name="pelanggan_no_hp" class="form-control"
                           placeholder="08xxxxxxxxxx"
                           value="<?= htmlspecialchars($_POST['pelanggan_no_hp'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="pelanggan_email" class="form-control"
                           placeholder="email@contoh.com (opsional)"
                           value="<?= htmlspecialchars($_POST['pelanggan_email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Lapangan <span class="required">*</span></label>
                    <select name="lapangan_id" id="lapangan_id" class="form-control" required>
                        <option value="">-- Pilih Lapangan --</option>
                        <?php if ($lapangans && $lapangans->num_rows > 0):
                            $lapangans->data_seek(0);
                            while($l = $lapangans->fetch_assoc()): ?>
                        <option value="<?= $l['id'] ?>"
                            data-harga="<?= $l['harga_per_jam'] ?>"
                            <?= (intval($_POST['lapangan_id'] ?? $pre_lapangan) == $l['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l['nama_lapangan']) ?> &mdash; <?= formatRupiah($l['harga_per_jam']) ?>/jam
                        </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Main <span class="required">*</span></label>
                    <input type="date" name="tanggal_main" class="form-control"
                           value="<?= htmlspecialchars($_POST['tanggal_main'] ?? date('Y-m-d')) ?>"
                           min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Mulai <span class="required">*</span></label>
                    <select name="jam_mulai" id="jam_mulai" class="form-control" required>
                        <option value="">-- Pilih Jam --</option>
                        <?php for($h=6; $h<=22; $h++):
                            $val = sprintf('%02d:00', $h);
                            $lbl = $val . ($h < 12 ? ' (Pagi)' : ($h < 17 ? ' (Siang)' : ' (Malam)')); ?>
                        <option value="<?= $val ?>" <?= (($_POST['jam_mulai'] ?? '') == $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jam Selesai <span class="required">*</span></label>
                    <select name="jam_selesai" id="jam_selesai" class="form-control" required>
                        <option value="">-- Pilih Jam --</option>
                        <?php for($h=7; $h<=23; $h++):
                            $val = sprintf('%02d:00', $h); ?>
                        <option value="<?= $val ?>" <?= (($_POST['jam_selesai'] ?? '') == $val) ? 'selected' : '' ?>><?= $val ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="alert alert-info" id="harga_display" style="margin-bottom:16px;">
                &#128161; Pilih lapangan dan jam untuk menghitung total otomatis
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Durasi (Jam)</label>
                    <input type="number" name="durasi_jam" id="durasi_jam" class="form-control" readonly
                           value="<?= intval($_POST['durasi_jam'] ?? 0) ?>">
                </div>
                <div class="form-group">
                    <label>Total Bayar (Rp) <span class="required">*</span></label>
                    <input type="number" name="total_bayar" id="total_bayar" class="form-control" readonly
                           value="<?= floatval($_POST['total_bayar'] ?? 0) ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="pelanggan_alamat" class="form-control" rows="2"
                          placeholder="Alamat pelanggan (opsional)..."><?= htmlspecialchars($_POST['pelanggan_alamat'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control" rows="3"
                          placeholder="Catatan tambahan (opsional)..."><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
            </div>

            <hr class="divider">
            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-lg">&#128197; Buat Booking</button>
                <a href="list.php" class="btn btn-secondary btn-lg">&#10060; Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
