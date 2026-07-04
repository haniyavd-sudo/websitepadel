// PadelBook - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {

    // ===== Mobile Nav Toggle =====
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.navbar')) {
                navMenu.classList.remove('open');
            }
        });
    }

    // ===== Close Alert =====
    document.querySelectorAll('.close-alert').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.alert').remove();
        });
    });

    // ===== Auto-close alerts after 5s =====
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // ===== Confirm Delete Modal =====
    window.confirmDelete = function(url, name) {
        const modal = document.getElementById('deleteModal');
        const msgEl = document.getElementById('deleteMsg');
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        if (modal && msgEl && confirmBtn) {
            msgEl.textContent = 'Apakah Anda yakin ingin menghapus "' + name + '"? Tindakan ini tidak dapat dibatalkan.';
            confirmBtn.href = url;
            modal.classList.add('show');
        }
    };

    window.closeModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.remove('show');
    };

    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('show');
        });
    });

    // ===== Hitung Total Bayar Otomatis (Booking Form) =====
    const lapanganSelect = document.getElementById('lapangan_id');
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    const totalBayarEl = document.getElementById('total_bayar');
    const durasiEl = document.getElementById('durasi_jam');
    const hargaDisplay = document.getElementById('harga_display');

    function hitungTotal() {
        if (!lapanganSelect || !jamMulai || !jamSelesai || !totalBayarEl) return;
        const harga = parseFloat(lapanganSelect.selectedOptions[0]?.dataset.harga || 0);
        const start = jamMulai.value;
        const end = jamSelesai.value;

        if (harga && start && end) {
            const [sh, sm] = start.split(':').map(Number);
            const [eh, em] = end.split(':').map(Number);
            const durasi = ((eh * 60 + em) - (sh * 60 + sm)) / 60;

            if (durasi > 0) {
                const total = harga * durasi;
                if (totalBayarEl) totalBayarEl.value = total.toFixed(0);
                if (durasiEl) durasiEl.value = durasi;
                if (hargaDisplay) {
                    hargaDisplay.textContent = 'Durasi: ' + durasi + ' jam × Rp ' +
                        harga.toLocaleString('id-ID') + ' = Rp ' + total.toLocaleString('id-ID');
                }
            } else {
                if (totalBayarEl) totalBayarEl.value = 0;
                if (durasiEl) durasiEl.value = 0;
                if (hargaDisplay) hargaDisplay.textContent = 'Jam selesai harus setelah jam mulai';
            }
        }
    }

    if (lapanganSelect) lapanganSelect.addEventListener('change', hitungTotal);
    if (jamMulai) jamMulai.addEventListener('change', hitungTotal);
    if (jamSelesai) jamSelesai.addEventListener('change', hitungTotal);

    // ===== Set min date pada input tanggal =====
    const tanggalInput = document.querySelector('input[name="tanggal_main"]');
    if (tanggalInput && !tanggalInput.value) {
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.setAttribute('min', today);
    }

    // ===== Search filter (client-side) =====
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr.searchable');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // ===== Print Invoice =====
    window.printInvoice = function() {
        window.print();
    };
});
