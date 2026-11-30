function confirmPinjam(judulBuku, kodeRak) {
    return confirm("Pinjam buku '" + judulBuku + "'?\nAmbil buku fisiknya di " + kodeRak + " (durasi pinjam 7 hari).");
}

function confirmReturn(namaMahasiswa, judulBuku, kodeTiket) {
    const labelTiket = kodeTiket ? " (" + kodeTiket + ")" : "";
    return confirm("Konfirmasi buku '" + judulBuku + "'" + labelTiket + " sudah dikembalikan fisik oleh " + namaMahasiswa + "?");
}

function filterKategori(kategori, tombolAktif) {
    document.querySelectorAll('.filter-pills .pill').forEach(function (btn) {
        btn.classList.remove('active');
    });
    if (tombolAktif) {
        tombolAktif.classList.add('active');
    }

    document.querySelectorAll('.book-grid .book-card').forEach(function (kartu) {
        const kategoriBuku = kartu.getAttribute('data-kategori') || '';
        kartu.style.display = (kategori === 'semua' || kategoriBuku === kategori) ? 'flex' : 'none';
    });
}

function filterTabelPetugas(kataKunci) {
    const kueri = kataKunci.toLowerCase().trim();
    const baris = document.querySelectorAll('#tabelPinjamanPetugas tbody tr');
    baris.forEach(function (tr) {
        if (tr.querySelector('.empty-cell')) return;
        const teks = tr.textContent.toLowerCase();
        tr.style.display = teks.includes(kueri) ? '' : 'none';
    });
}
