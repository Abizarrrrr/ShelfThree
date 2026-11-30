<?php
require_once __DIR__ . '/../layouts/header.php';
$activeLoanCount = $activeLoanCount ?? 0;
$maxActiveLoans = $maxActiveLoans ?? 2;
?>

<?php if ($isSuspended): ?>
    <div class="alert alert-suspend">
        <strong>AKUN DISUSPEND SEMENTARA:</strong> Segera serahkan buku berstatus <strong>TERLAMBAT</strong> kepada petugas perpustakaan untuk membuka blokir peminjaman.
    </div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h2>Tiket & Riwayat Pinjaman</h2>
        <p class="subtitle">Tunjukkan nomor tiket <strong>#TR-XXXX</strong> kepada petugas di pintu keluar</p>
    </div>
    <div class="quota-pill <?= ($activeLoanCount >= $maxActiveLoans) ? 'quota-full' : 'quota-ok' ?>">
        Aktif: <strong><?= (int)$activeLoanCount ?>/<?= (int)$maxActiveLoans ?> Buku</strong>
    </div>
</div>

<table class="data-table responsive-table">
    <thead>
        <tr>
            <th>No. Tiket</th>
            <th>Judul Buku</th>
            <th>Rak</th>
            <th>Tgl Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($loans)): ?>
            <tr><td colspan="7" class="empty-cell">Belum ada riwayat peminjaman buku.</td></tr>
        <?php else: ?>
            <?php foreach ($loans as $loan): ?>
                <?php $kodeTiket = sprintf('#TR-%04d', (int)$loan['id']); ?>
                <tr>
                    <td data-label="No. Tiket"><span class="ticket-badge"><?= $kodeTiket ?></span></td>
                    <td data-label="Judul Buku"><strong><?= htmlspecialchars($loan['judul']) ?></strong><br><small class="muted"><?= htmlspecialchars($loan['penulis']) ?></small></td>
                    <td data-label="Rak"><span class="rak-tag"><?= htmlspecialchars($loan['kode_rak']) ?></span></td>
                    <td data-label="Tgl Pinjam"><?= htmlspecialchars($loan['tanggal_pinjam']) ?></td>
                    <td data-label="Jatuh Tempo"><?= htmlspecialchars($loan['jatuh_tempo']) ?></td>
                    <td data-label="Status">
                        <?php if ($loan['status'] === 'dikembalikan'): ?>
                            <span class="status-badge status-done">DIKEMBALIKAN</span>
                        <?php elseif ($loan['is_terlambat']): ?>
                            <span class="status-badge status-late">TERLAMBAT</span>
                        <?php else: ?>
                            <span class="status-badge status-active">DIPINJAM</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Keterangan">
                        <?php if ($loan['status'] === 'dikembalikan'): ?>
                            <small>Kembali tgl <?= htmlspecialchars($loan['tanggal_kembali']) ?></small>
                        <?php else: ?>
                            <small>Serahkan buku fisik ke petugas</small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
