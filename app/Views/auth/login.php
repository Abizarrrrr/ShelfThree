<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="auth-card">
    <h2>Login ShelfThree</h2>
    <p class="subtitle">Masuk sebagai Mahasiswa atau Petugas Perpustakaan</p>
    <form action="<?= htmlspecialchars($baseUrl) ?>/login" method="POST">
        <div class="form-group">
            <label>NIM (Mahasiswa) / Username (Petugas)</label>
            <input type="text" name="nim_username" placeholder="Contoh: 1313625001 atau petugas01" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>
    <p class="auth-footer">Mahasiswa baru? <a href="<?= htmlspecialchars($baseUrl) ?>/register">Daftar akun di sini</a></p>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
