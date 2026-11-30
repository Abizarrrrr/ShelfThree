<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Dashboard Petugas</h2>
        <p class="subtitle">Verifikasi tiket pengembalian fisik dan kelola stok koleksi buku</p>
    </div>
    <span class="quota-pill quota-ok">Pinjaman Aktif: <strong><?= count($activeLoans) ?></strong></span>
</div>

<div class="section-box">
    <div class="section-top">
        <h3>1. Verifikasi Pengembalian & Peminjaman Aktif</h3>
        <input type="text" id="cariTiket" class="quick-filter" placeholder="Cari #TR-0001, NIM, atau judul..." onkeyup="filterTabelPetugas(this.value)">
    </div>

    <table class="data-table responsive-table" id="tabelPinjamanPetugas">
        <thead>
            <tr>
                <th>No. Tiket</th>
                <th>Mahasiswa</th>
                <th>Judul Buku</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($activeLoans)): ?>
                <tr><td colspan="6" class="empty-cell">Tidak ada buku yang sedang dipinjam saat ini.</td></tr>
            <?php else: ?>
                <?php foreach ($activeLoans as $loan): ?>
                    <?php $kodeTiket = sprintf('#TR-%04d', (int)$loan['id']); ?>
                    <tr>
                        <td data-label="No. Tiket"><span class="ticket-badge"><?= $kodeTiket ?></span></td>
                        <td data-label="Mahasiswa">
                            <strong><?= htmlspecialchars($loan['nama_mahasiswa']) ?></strong><br>
                            <small class="muted">NIM: <?= htmlspecialchars($loan['nim_username']) ?></small>
                        </td>
                        <td data-label="Judul Buku"><?= htmlspecialchars($loan['judul']) ?> <span class="rak-tag"><?= htmlspecialchars($loan['kode_rak']) ?></span></td>
                        <td data-label="Jatuh Tempo"><?= htmlspecialchars($loan['jatuh_tempo']) ?></td>
                        <td data-label="Status">
                            <?php if ($loan['is_terlambat']): ?>
                                <span class="status-badge status-late">TERLAMBAT</span>
                            <?php else: ?>
                                <span class="status-badge status-active">DIPINJAM</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Aksi">
                            <form action="<?= htmlspecialchars($baseUrl) ?>/petugas/return" method="POST" onsubmit="return confirmReturn('<?= htmlspecialchars($loan['nama_mahasiswa'], ENT_QUOTES) ?>', '<?= htmlspecialchars($loan['judul'], ENT_QUOTES) ?>', '<?= $kodeTiket ?>')">
                                <input type="hidden" name="loan_id" value="<?= (int)$loan['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">Konfirmasi Kembali</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="section-box" style="margin-top: 28px;">
    <h3>2. Tambah Koleksi & Kelola Stok Buku</h3>
    <form action="<?= htmlspecialchars($baseUrl) ?>/petugas/books/store" method="POST" class="add-book-form">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="text" name="kategori" placeholder="Kategori (mis. Basis Data)" required>
        <input type="text" name="kode_rak" placeholder="Kode Rak (mis. Rak A-1)" required>
        <input type="number" name="stok" placeholder="Stok" min="0" required class="input-stok">
        <button type="submit" class="btn btn-primary">+ Simpan Buku</button>
    </form>

    <table class="data-table responsive-table">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Rak</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td data-label="Judul Buku"><strong><?= htmlspecialchars($book['judul']) ?></strong></td>
                    <td data-label="Penulis"><?= htmlspecialchars($book['penulis']) ?></td>
                    <td data-label="Kategori"><span class="badge-category"><?= htmlspecialchars($book['kategori']) ?></span></td>
                    <td data-label="Rak"><span class="rak-tag"><?= htmlspecialchars($book['kode_rak']) ?></span></td>
                    <td data-label="Stok"><strong><?= (int)$book['stok'] ?></strong></td>
                    <td data-label="Aksi">
                        <form action="<?= htmlspecialchars($baseUrl) ?>/petugas/books/add-stock" method="POST">
                            <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
                            <button type="submit" class="btn btn-primary btn-sm">+1 Stok</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
