-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Jan 2026 pada 05.52
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sdn5_mamben_daya`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(3, 'admin', 'admin', '2026-01-07 01:32:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `judul`, `konten`, `gambar`, `created_at`, `updated_at`) VALUES
(3, 'Upacara Bendera Hari Senin', 'SDN 5 Mamben Daya secara rutin melaksanakan upacara bendera setiap hari Senin di halaman sekolah. Kegiatan ini diikuti oleh seluruh siswa, guru, dan tenaga kependidikan dengan penuh disiplin dan khidmat.\r\n\r\nUpacara bendera bertujuan untuk menanamkan rasa cinta tanah air, meningkatkan kedisiplinan, serta membentuk karakter siswa sejak dini. Dalam pelaksanaannya, petugas upacara berasal dari siswa yang telah ditunjuk dan dilatih sebelumnya oleh guru pembina.\r\n\r\nMelalui kegiatan ini, diharapkan siswa dapat memahami pentingnya nilai-nilai kebangsaan serta menerapkannya dalam kehidupan sehari-hari, baik di lingkungan sekolah maupun di luar sekolah.', '1767761008.jpg', '2026-01-07 04:43:03', '2026-01-07 04:46:28'),
(4, 'Kegiatan Gotong Royong Sekolah', 'Dalam rangka menciptakan lingkungan sekolah yang bersih, sehat, dan nyaman, SDN 5 Mamben Daya melaksanakan kegiatan gotong royong yang melibatkan seluruh warga sekolah.\r\n\r\nKegiatan ini dilakukan secara bersama-sama oleh siswa, guru, dan staf sekolah dengan membersihkan ruang kelas, halaman sekolah, taman, serta fasilitas umum lainnya. Gotong royong ini juga bertujuan untuk menanamkan nilai kebersamaan, tanggung jawab, dan kepedulian terhadap lingkungan.\r\n\r\nDengan adanya kegiatan gotong royong, diharapkan siswa memiliki kesadaran untuk selalu menjaga kebersihan dan keindahan lingkungan sekolah sebagai bagian dari budaya hidup bersih.', '1767761017.png', '2026-01-07 04:43:03', '2026-01-07 04:46:28'),
(5, 'Lomba 17 Agustus', 'Dalam rangka memperingati Hari Ulang Tahun Kemerdekaan Republik Indonesia, SDN 5 Mamben Daya menyelenggarakan berbagai perlombaan yang diikuti oleh seluruh siswa dengan penuh semangat dan antusiasme.\r\n\r\nBerbagai jenis lomba diadakan, seperti lomba balap karung, makan kerupuk, tarik tambang, dan lomba kebersihan kelas. Kegiatan ini bertujuan untuk menumbuhkan rasa nasionalisme, mempererat kebersamaan, serta memberikan hiburan yang mendidik bagi siswa.\r\n\r\nKegiatan lomba 17 Agustus ditutup dengan pembagian hadiah kepada para pemenang dan berlangsung dengan aman, tertib, serta penuh kegembiraan.', '1767761026.png', '2026-01-07 04:43:03', '2026-01-07 04:46:28'),
(6, 'Kegiatan Pramuka Rutin', 'Kegiatan pramuka rutin di SDN 5 Mamben Daya dilaksanakan setiap minggu sebagai salah satu kegiatan ekstrakurikuler wajib bagi siswa.\r\n\r\nMelalui kegiatan pramuka, siswa dilatih untuk memiliki sikap disiplin, mandiri, bertanggung jawab, serta mampu bekerja sama dalam tim. Materi kegiatan meliputi baris-berbaris, tali-temali, penjelajahan, dan pembentukan karakter.\r\n\r\nKegiatan ini dibimbing langsung oleh guru pembina pramuka dan diharapkan dapat membentuk pribadi siswa yang berakhlak baik, berjiwa kepemimpinan, serta cinta terhadap alam dan lingkungan.', '1767761035.jpg', '2026-01-07 04:43:03', '2026-01-07 04:46:28'),
(7, 'Peringatan Maulid Nabi', 'SDN 5 Mamben Daya mengadakan kegiatan peringatan Maulid Nabi Muhammad SAW sebagai bentuk pembinaan keimanan dan ketakwaan siswa.\r\n\r\nKegiatan ini diisi dengan pembacaan shalawat, ceramah keagamaan, serta penampilan siswa yang membawakan puisi dan lagu religi. Seluruh siswa mengikuti kegiatan dengan tertib dan penuh khidmat.\r\n\r\nMelalui peringatan Maulid Nabi, diharapkan siswa dapat meneladani akhlak mulia Nabi Muhammad SAW dan menerapkannya dalam kehidupan sehari-hari, baik di lingkungan sekolah maupun di rumah.', '1767761044.jpg', '2026-01-07 04:43:03', '2026-01-07 04:46:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `pembimbing` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id`, `nama`, `deskripsi`, `pembimbing`, `created_at`, `updated_at`) VALUES
(3, 'Pramuka', 'Kegiatan pembentukan karakter, kedisiplinan, dan kepemimpinan siswa.', 'Bapak Ahmad', '2026-01-07 04:43:03', '2026-01-07 04:43:03'),
(4, 'Drumband', 'Kegiatan seni musik untuk mengembangkan bakat dan kekompakan siswa.', 'Ibu Siti', '2026-01-07 04:43:03', '2026-01-07 04:43:03'),
(5, 'Sepak Bola', 'Kegiatan olahraga untuk meningkatkan kesehatan dan sportivitas.', 'Bapak Hasan', '2026-01-07 04:43:03', '2026-01-07 04:43:03'),
(6, 'Seni Tari', 'Kegiatan seni budaya daerah untuk menumbuhkan kreativitas siswa.', 'Ibu Nurhayati', '2026-01-07 04:43:03', '2026-01-07 04:43:03'),
(7, 'Tahfidz Al-Qur\'an', 'Kegiatan keagamaan untuk meningkatkan hafalan Al-Qur’an siswa.', 'Ustadz Rahman', '2026-01-07 04:43:03', '2026-01-07 04:43:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `nama`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(4, 'klas', 'fffff', '1767755100.jpg', '2026-01-07 03:05:00', '2026-01-07 03:05:00'),
(5, 'ojiik', 'a', '1767755714.jpeg', '2026-01-07 03:15:14', '2026-01-07 03:15:14'),
(6, 'Ruang Kelas', 'Ruang kelas yang nyaman dan bersih untuk kegiatan belajar mengajar siswa.', '1767761326.png', '2026-01-07 04:43:03', '2026-01-07 04:48:46'),
(7, 'Perpustakaan', 'Perpustakaan sekolah dengan koleksi buku pelajaran dan bacaan anak.', '1767761317.png', '2026-01-07 04:43:03', '2026-01-07 04:48:37'),
(8, 'Lapangan Upacara', 'Lapangan sekolah yang digunakan untuk upacara dan kegiatan olahraga.', '1767761302.png', '2026-01-07 04:43:03', '2026-01-07 04:48:22'),
(9, 'Ruang Guru', 'Ruang kerja guru untuk persiapan dan administrasi pembelajaran.', '1767761282.png', '2026-01-07 04:43:03', '2026-01-07 04:48:02'),
(10, 'Toilet Sekolah', 'Fasilitas toilet siswa dan guru yang terjaga kebersihannya.', '1767761273.jpg', '2026-01-07 04:43:03', '2026-01-07 04:47:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `gambar`, `created_at`) VALUES
(1, NULL, '1767750930_3f9383fb.png', '2026-01-07 01:55:30'),
(2, NULL, '1767750930_d02f044e.png', '2026-01-07 01:55:30'),
(3, NULL, '1767750930_e9d86b1c.png', '2026-01-07 01:55:30'),
(4, NULL, '1767750930_24d7a45c.png', '2026-01-07 01:55:30'),
(5, NULL, '1767750930_8784b4ca.png', '2026-01-07 01:55:30'),
(6, NULL, '1767750930_3e1fc12c.png', '2026-01-07 01:55:30'),
(7, NULL, '1767750930_12581a4c.png', '2026-01-07 01:55:30'),
(8, NULL, '1767750930_4181c831.png', '2026-01-07 01:55:30'),
(9, NULL, '1767750930_94d274be.png', '2026-01-07 01:55:30'),
(10, NULL, '1767750930_eb4dfb0b.png', '2026-01-07 01:55:30'),
(11, NULL, '1767750930_a67aa620.png', '2026-01-07 01:55:30'),
(12, NULL, '1767750930_1a417131.png', '2026-01-07 01:55:30'),
(13, NULL, '1767750930_cdd202be.png', '2026-01-07 01:55:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_sekolah`
--

CREATE TABLE `profil_sekolah` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `jumbotron_gambar` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`id`, `nama`, `npsn`, `alamat`, `telepon`, `email`, `tagline`, `visi`, `misi`, `logo`, `updated_at`, `jumbotron_gambar`, `latitude`, `longitude`) VALUES
(1, 'SDN 5 Mamben Daya', '20406043', 'Jalan Pendidikan No. 5, Mamben Daya', '0812-3456-7890', 'sdn5@example.com', '', 'Mencetak generasi yang cerdas, berkarakter, dan berwawasan global', '1. Menyelenggarakan pendidikan berkualitas\r\n2. Mengembangkan karakter siswa\r\n3. Membina keterampilan dan kreativitas', NULL, '2026-01-07 02:57:55', 'jumbotron_1767751672.jpg', -8.56883900, 116.55116310);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
