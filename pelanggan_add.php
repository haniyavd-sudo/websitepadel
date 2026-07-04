<?php
session_start();
require_once 'config.php';
$page_title = 'Tambah Pelanggan';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = sanitize($conn, $_POST['nama']   ?? '');
    $no_hp  = sanitize($conn, $_POST['no_hp']  ?? '');
    $email  = sanitize($conn, $_POST['email']  ?? '');
    $alamat = sanitize($conn, $_POST['alamat'] ?? '');

    if (!$nama)  $errors[] = 'Nama pelanggan wajib diisi.';
    if (!$no_hp) $errors[] = 'No. HP wajib diisi.';

    if (empty($errors)) {
        // PERBAIKAN: email bisa NULL jika kosong
        $email_val = $email ? "'$email'" : 'NULL';
        $sql = "INSERT INTO pelanggan (nama, no_hp, email, alamat)
                VALUES ('$nama', '$no_hp', $email_val, '$alamat')";
        if ($conn->query($sql)) {
            $_SESSION['flash_msg']  = 'Pelanggan "' . htmlspecialchars($nama) . '" berhasil ditambahkan!';
            $_SESSION['flash_type'] = 'success';
            header('Location: pelanggan_list.php');
            exit();
        } else {
            $errors[] = 'Gagal menyimpan: ' . $conn->error;
        }
    }
}

include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">&#10133; Tambah Pelanggan</h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="pelanggan_list.php">Pelanggan</a> / Tambah Baru</div>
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
    <div class="card-header">&#128101; Form Tambah Pelanggan</div>
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           placeholder="Nama lengkap pelanggan"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>No. HP <span class="required">*</span></label>
                    <input type="text" name="no_hp" class="form-control"
                           placeholder="08xxxxxxxxxx"
                           value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="email@contoh.com (opsional)"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"
                          placeholder="Alamat lengkap (opsional)..."><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
            </div>
            <hr class="divider">
            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-lg">&#128190; Simpan Pelanggan</button>
                <a href="pelanggan_list.php" class="btn btn-secondary btn-lg">&#10060; Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
