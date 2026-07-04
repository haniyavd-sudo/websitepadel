<?php
session_start();
require_once 'config.php';
$page_title = 'Edit Pelanggan';

$id   = intval($_GET['id'] ?? 0);
if (!$id) {
    $_SESSION['flash_msg']  = 'ID tidak valid.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: pelanggan_list.php'); exit();
}
$data = $conn->query("SELECT * FROM pelanggan WHERE id=$id")->fetch_assoc();
if (!$data) {
    $_SESSION['flash_msg']  = 'Pelanggan tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: pelanggan_list.php'); exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = sanitize($conn, $_POST['nama']   ?? '');
    $no_hp  = sanitize($conn, $_POST['no_hp']  ?? '');
    $email  = sanitize($conn, $_POST['email']  ?? '');
    $alamat = sanitize($conn, $_POST['alamat'] ?? '');

    if (!$nama)  $errors[] = 'Nama pelanggan wajib diisi.';
    if (!$no_hp) $errors[] = 'No. HP wajib diisi.';

    if (empty($errors)) {
        $email_val = $email ? "'$email'" : 'NULL';
        $sql = "UPDATE pelanggan SET nama='$nama', no_hp='$no_hp', email=$email_val, alamat='$alamat' WHERE id=$id";
        if ($conn->query($sql)) {
            $_SESSION['flash_msg']  = 'Pelanggan berhasil diperbarui!';
            $_SESSION['flash_type'] = 'success';
            header('Location: pelanggan_list.php'); exit();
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
        <h1 class="page-title">&#9999; Edit Pelanggan</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="pelanggan_list.php">Pelanggan</a> / Edit</div>
    </div>
    <a href="pelanggan_list.php" class="btn btn-secondary">&larr; Kembali</a>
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
    <div class="card-header">&#128101; Edit Pelanggan &mdash; <?= htmlspecialchars($data['nama']) ?></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= htmlspecialchars($d['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label>No. HP <span class="required">*</span></label>
                    <input type="text" name="no_hp" class="form-control"
                           value="<?= htmlspecialchars($d['no_hp']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($d['email'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($d['alamat'] ?? '') ?></textarea>
            </div>
            <hr class="divider">
            <div class="btn-group">
                <button type="submit" class="btn btn-warning btn-lg">&#128190; Perbarui Pelanggan</button>
                <a href="pelanggan_list.php" class="btn btn-secondary btn-lg">&#10060; Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
