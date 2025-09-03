-- Create database
CREATE DATABASE IF NOT EXISTS ppdb_db;
USE ppdb_db;

-- Table: users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'siswa') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: jurusan
CREATE TABLE jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- Table: siswa
CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    nisn VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    ttl DATE NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(100) NOT NULL,
    jurusan_pilihan INT,
    status_pendaftaran ENUM('pending', 'diterima', 'ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_pilihan) REFERENCES jurusan(id) ON DELETE SET NULL
);

-- Table: pengumuman
CREATE TABLE pengumuman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: log_pendaftaran
CREATE TABLE log_pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    aktivitas VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample jurusan
INSERT INTO jurusan (nama_jurusan, deskripsi) VALUES
('Rekayasa Perangkat Lunak', 'Jurusan yang mempelajari pengembangan perangkat lunak dan aplikasi'),
('Teknik Komputer dan Jaringan', 'Jurusan yang mempelajari jaringan komputer dan infrastruktur IT'),
('Multimedia', 'Jurusan yang mempelajari desain grafis, animasi, dan produksi media digital'),
('Otomotif', 'Jurusan yang mempelajari perawatan dan perbaikan kendaraan bermotor'),
('Teknik Mesin', 'Jurusan yang mempelajari perancangan dan pembuatan mesin industri');

-- Insert sample pengumuman
INSERT INTO pengumuman (judul, isi, tanggal) VALUES
('Pembukaan Pendaftaran Tahun Ajaran 2023/2024', 'Dengan ini kami umumkan bahwa pendaftaran peserta didik baru untuk tahun ajaran 2023/2024 telah dibuka mulai tanggal 1 Juli 2023.', '2023-07-01'),
('Jadwal Seleksi Administrasi', 'Seleksi administrasi akan dilaksanakan pada tanggal 10-15 Juli 2023. Pastikan berkas pendaftaran sudah lengkap.', '2023-07-05'),
('Pengumuman Hasil Seleksi', 'Hasil seleksi administrasi akan diumumkan pada tanggal 20 Juli 2023 melalui website ini dan media sosial resmi sekolah.', '2023-07-15');