<?php
session_start();
require_once 'config.php';
$page_title = 'Detail Booking';

$id = intval($_GET['id'] ?? 0);
$b = $conn->query("
    SELECT b.*, p.nama AS nama_pelanggan, p.email, p.no_hp, p.alamat,
           l.nama_lapangan, l.jenis, l.harga_per_jam, l.fasilitas
    FROM booking b
    JOIN pelanggan p ON b.pelanggan_id = p.id
    JOIN lapangan l ON b.lapangan_id = l.id
    WHERE b.id = $id
")->fetch_assoc();

if (!$b) redirect('list.php', 'Booking tidak ditemukan.', 'danger');

include 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">📋 <?= htmlspecialchars($b['kode_booking']) ?></h1>
        <div class="breadcrumb"><a href="index.php">Dashboard</a> / <a href="list.php">Booking</a> / Detail</div>
    </div>
    <div class="btn-group">
        <button class="btn btn-info" onclick="printInvoice()">🖨️ Cetak Invoice</button>
        <a href="edit.php?id=<?= $id ?>" class="btn btn-warning">✏️ Edit</a>
        <button class="btn btn-danger" onclick="confirmDelete('delete.php?id=<?= $id ?>', '<?= htmlspecialchars($b['kode_booking']) ?>')">🗑️ Hapus</button>
        <a href="list.php" class="btn btn-secondary">← Kembali</a>
    </div>
</div>

<!-- Invoice -->
<div class="invoice-box">
    <div class="invoice-header">
        <div style="font-size:2.5rem;">🏓</div>
        <h1>PadelBook</h1>
        <p style="opacity:0.85;font-size:0.9rem;">Sistem Booking Lapangan Padel</p>
        <div style="margin-top:16px;padding:10px 20px;background:rgba(255,255,255,0.15);border-radius:8px;display:inline-block;">
            <strong style="font-size:1.2rem;"><?= htmlspecialchars($b['kode_booking']) ?></strong>
        </div>
    </div>

    <div class="invoice-body">
        <!-- Status -->
        <div style="text-align:center;margin-bottom:24px;">
            <span style="font-size:1.1rem;"><?= badgeStatus($b['status']) ?></span>
        </div>

        <div class="form-grid" style="gap:0;">
            <!-- Info Pelanggan -->
            <div>
                <h3 style="color:var(--primary);margin-bottom:12px;font-size:0.9rem;text-transform:uppercase;letter-spacing:1px;">👥 Data Pelanggan</h3>
                <div class="invoice-row">
                    <span>Nama</span>
                    <strong><?= htmlspecialchars($b['nama_pelanggan']) ?></strong>
                </div>
                <div class="invoice-row">
                    <span>No. HP</span>
                    <strong><?= htmlspecialchars($b['no_hp']) ?></strong>
                </div>
                <div class="invoice-row">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($b['email']) ?></strong>
                </div>
                <?php if ($b['alamat']): ?>
                <div class="invoice-row">
                    <span>Alamat</span>
                    <strong><?= htmlspecialchars($b['alamat']) ?></strong>
                </div>
                <?php endif; ?>
            </div>

            <div style="border-left:2px dashed var(--border);margin:0 20px;" class="divider-v"></div>

            <!-- Info Lapangan -->
            <div>
                <h3 style="color:var(--primary);margin-bottom:12px;font-size:0.9rem;text-transform:uppercase;letter-spacing:1px;">🏟️ Data Lapangan</h3>
                <div class="invoice-row">
                    <span>Lapangan</span>
                    <strong><?= htmlspecialchars($b['nama_lapangan']) ?></strong>
                </div>
                <div class="invoice-row">
                    <span>Jenis</span>
                    <strong><?= $b['jenis'] === 'indoor' ? '🏢 Indoor' : '☀️ Outdoor' ?></strong>
                </div>
                <div class="invoice-row">
                    <span>Harga/Jam</span>
                    <strong><?= formatRupiah($b['harga_per_jam']) ?></strong>
                </div>
            </div>
        </div>

        <hr class="divider">

        <!-- Info Booking -->
        <h3 style="color:var(--primary);margin-bottom:12px;font-size:0.9rem;text-transform:uppercase;letter-spacing:1px;">📅 Detail Booking</h3>
        <div class="invoice-row">
            <span>Tanggal Main</span>
            <strong><?= formatTanggal($b['tanggal_main']) ?></strong>
        </div>
        <div class="invoice-row">
            <span>Jam Mulai</span>
            <strong><?= substr($b['jam_mulai'],0,5) ?> WIB</strong>
        </div>
        <div class="invoice-row">
            <span>Jam Selesai</span>
            <strong><?= substr($b['jam_selesai'],0,5) ?> WIB</strong>
        </div>
        <div class="invoice-row">
            <span>Durasi</span>
            <strong><?= $b['durasi_jam'] ?> Jam</strong>
        </div>
        <?php if ($b['catatan']): ?>
        <div class="invoice-row">
            <span>Catatan</span>
            <span><?= htmlspecialchars($b['catatan']) ?></span>
        </div>
        <?php endif; ?>

        <!-- Total -->
        <div class="invoice-total">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <div style="font-size:0.8rem;color:var(--secondary);">TOTAL PEMBAYARAN</div>
                    <div style="font-size:1.8rem;font-weight:800;color:var(--primary);">
                        <?= formatRupiah($b['total_bayar']) ?>
                    </div>
                    <div style="font-size:0.8rem;color:var(--secondary);">
                        <?= $b['durasi_jam'] ?> jam × <?= formatRupiah($b['harga_per_jam']) ?>
                    </div>
                </div>
                <div style="font-size:3rem;"><?= $b['status'] === 'selesai' ? '✅' : '💳' ?></div>
            </div>
        </div>

        <div style="text-align:center;margin-top:20px;color:var(--secondary);font-size:0.8rem;">
            <p>Dicetak pada: <?= date('d M Y H:i') ?> WIB</p>
            <p>Terima kasih telah menggunakan layanan PadelBook! 🏓</p>
        </div>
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
