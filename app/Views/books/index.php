<?php
require_once __DIR__ . '/../layouts/header.php';
$activeLoanCount = $activeLoanCount ?? 0;
$maxActiveLoans = $maxActiveLoans ?? 2;
$borrowedBookIds = $borrowedBookIds ?? [];
$isQuotaFull = ($activeLoanCount >= $maxActiveLoans);
$kategoriList = array_values(array_unique(array_column($books, 'kategori')));
?>

<?php if ($isSuspended): ?>
    <div class="alert alert-suspend">
        <strong>AKUN DISUSPEND SEMENTARA:</strong> Anda memiliki buku melewati jatuh tempo. Kembalikan buku fisik ke petugas agar hak pinjam aktif kembali.
    </div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h2>Katalog Buku</h2>
        <p class="subtitle">Pilih buku tersedia dan ambil langsung sesuai kode rak</p>
    </div>
    <div class="quota-pill <?= $isQuotaFull ? 'quota-full' : 'quota-ok' ?>">
        Kuota: <strong><?= (int)$activeLoanCount ?>/<?= (int)$maxActiveLoans ?> Buku</strong>
    </div>
</div>

<form action="<?= htmlspecialchars($baseUrl) ?>/books" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Cari judul, penulis, atau kategori..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<div class="filter-pills">
    <button type="button" class="pill active" onclick="filterKategori('semua', this)">Semua</button>
    <?php foreach ($kategoriList as $kat): ?>
        <button type="button" class="pill" onclick="filterKategori('<?= htmlspecialchars($kat, ENT_QUOTES) ?>', this)"><?= htmlspecialchars($kat) ?></button>
    <?php endforeach; ?>
</div>

<div class="book-grid">
    <?php foreach ($books as $book): ?>
        <?php
        $bookId = (int)$book['id'];
        $stok = (int)$book['stok'];
        $sedangDipinjam = in_array($bookId, $borrowedBookIds, true);
        ?>
        <div class="book-card" data-kategori="<?= htmlspecialchars($book['kategori']) ?>">
            <div>
                <span class="badge-category"><?= htmlspecialchars($book['kategori']) ?></span>
                <h3><?= htmlspecialchars($book['judul']) ?></h3>
                <p class="author"><?= htmlspecialchars($book['penulis']) ?></p>
            </div>
            <div>
                <div class="book-meta">
                    <span class="rak-tag"><?= htmlspecialchars($book['kode_rak']) ?></span>
                    <span class="stok-tag <?= $stok > 0 ? 'stok-ada' : 'stok-habis' ?>">Stok: <?= $stok ?></span>
                </div>

                <?php if ($isSuspended): ?>
                    <button class="btn btn-disabled btn-block" disabled>Akun Disuspend</button>
                <?php elseif ($sedangDipinjam): ?>
                    <button class="btn btn-disabled btn-block" disabled>Sedang Dipinjam</button>
                <?php elseif ($isQuotaFull): ?>
                    <button class="btn btn-disabled btn-block" disabled>Kuota Penuh (<?= (int)$activeLoanCount ?>/<?= (int)$maxActiveLoans ?>)</button>
                <?php elseif ($stok > 0): ?>
                    <form action="<?= htmlspecialchars($baseUrl) ?>/loans/borrow" method="POST" onsubmit="return confirmPinjam('<?= htmlspecialchars($book['judul'], ENT_QUOTES) ?>', '<?= htmlspecialchars($book['kode_rak'], ENT_QUOTES) ?>')">
                        <input type="hidden" name="book_id" value="<?= $bookId ?>">
                        <button type="submit" class="btn btn-primary btn-block">Pinjam Buku</button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-disabled btn-block" disabled>Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
