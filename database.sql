CREATE DATABASE IF NOT EXISTS shelfthree_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shelfthree_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim_username VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa', 'petugas') NOT NULL DEFAULT 'mahasiswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kode_rak VARCHAR(20) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    CONSTRAINT chk_books_stok_non_negative CHECK (stok >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam',
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (nim_username, nama, password, role) VALUES
('1313625001', 'Budi Santoso', '$2y$10$XNBt1DQkSBdAXO5kAHV3jOnXqW9hrd9ttNB4sB/yzVadTFWdaTORi', 'mahasiswa'),
('1313625002', 'Siti Aminah', '$2y$10$XNBt1DQkSBdAXO5kAHV3jOnXqW9hrd9ttNB4sB/yzVadTFWdaTORi', 'mahasiswa'),
('petugas01', 'Petugas Perpustakaan', '$2y$10$XNBt1DQkSBdAXO5kAHV3jOnXqW9hrd9ttNB4sB/yzVadTFWdaTORi', 'petugas');

INSERT INTO books (judul, penulis, kategori, kode_rak, stok) VALUES
('Clean Code', 'Robert C. Martin', 'Pemrograman', 'Rak A-1', 3),
('Database System Concepts', 'Abraham Silberschatz', 'Basis Data', 'Rak B-2', 2),
('Algoritma dan Pemrograman C++', 'Rinaldi Munir', 'Algoritma', 'Rak A-3', 4),
('Introduction to Algorithms', 'Thomas H. Cormen', 'Algoritma', 'Rak A-4', 1),
('Don''t Make Me Think', 'Steve Krug', 'UI/UX Design', 'Rak C-1', 0);

INSERT INTO loans (user_id, book_id, tanggal_pinjam, jatuh_tempo, status) VALUES
(2, 2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'dipinjam');
