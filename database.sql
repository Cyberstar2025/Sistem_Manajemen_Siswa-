CREATE DATABASE IF NOT EXISTS db_mahasiswa;

USE db_mahasiswa;

DROP TABLE IF EXISTS mahasiswa;

CREATE TABLE mahasiswa (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES
('2021001', 'Ahmad Rizki', 'Teknik Informatika', 'ahmad.rizki@email.com'),
('2021002', 'Siti Nurhaliza', 'Sistem Informasi', 'siti.nurhaliza@email.com'),
('2021003', 'Budi Santoso', 'Teknik Komputer', 'budi.santoso@email.com'),
('2021004', 'Dewi Lestari', 'Teknik Informatika', 'dewi.lestari@email.com'),
('2021005', 'Eko Prasetyo', 'Sistem Informasi', 'eko.prasetyo@email.com');

SELECT * FROM mahasiswa;
