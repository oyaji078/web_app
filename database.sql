CREATE DATABASE IF NOT EXISTS sdn5_mamben_daya;
USE sdn5_mamben_daya;

CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profil_sekolah (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    npsn VARCHAR(20),
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    tagline VARCHAR(255),
    visi TEXT,
    misi TEXT,
    logo VARCHAR(255),
    jumbotron_gambar VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE fasilitas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE ekstrakurikuler (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    pembimbing VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE berita (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE galeri (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(100),
    gambar VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin (username, password) VALUES ('admin', 'admin123');
INSERT INTO profil_sekolah (nama, npsn, alamat, telepon, email, tagline, visi, misi) VALUES 
('SDN 5 Mamben Daya', '20406043', 'Jalan Pendidikan No. 5, Mamben Daya', '0812-3456-7890', 'sdn5@example.com', 
'Membangun Generasi Berkarakter dan Berprestasi',
'Mencetak generasi yang cerdas, berkarakter, dan berwawasan global', 
'1. Menyelenggarakan pendidikan berkualitas\n2. Mengembangkan karakter siswa\n3. Membina keterampilan dan kreativitas');
