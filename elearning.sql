-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 20 Jul 2025 pada 15.42
-- Versi Server: 10.1.8-MariaDB
-- PHP Version: 5.6.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elearning`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `analisis`
--

CREATE TABLE `analisis` (
  `id_analisis` int(100) NOT NULL,
  `id_ujian` int(100) NOT NULL,
  `id_soal` int(100) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `jawaban` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas_tugas`
--

CREATE TABLE `kelas_tugas` (
  `id_klstugas` int(11) NOT NULL,
  `id_tugas` int(11) NOT NULL,
  `id_kelas` int(5) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `kelas_tugas`
--

INSERT INTO `kelas_tugas` (`id_klstugas`, `id_tugas`, `id_kelas`, `id_jurusan`, `aktif`) VALUES
(27, 23, 21, 9, 'Y'),
(28, 24, 21, 9, 'Y'),
(48, 43, 31, 12, 'N'),
(49, 43, 31, 12, 'Y'),
(50, 44, 31, 12, 'Y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas_ujian`
--

CREATE TABLE `kelas_ujian` (
  `id_klsujian` int(11) NOT NULL,
  `id_ujian` int(5) NOT NULL,
  `id_kelas` int(5) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `kelas_ujian`
--

INSERT INTO `kelas_ujian` (`id_klsujian`, `id_ujian`, `id_kelas`, `id_jurusan`, `aktif`) VALUES
(66, 58, 31, 12, 'Y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai`
--

CREATE TABLE `nilai` (
  `id_nilai` int(10) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_ujian` varchar(100) NOT NULL,
  `acak_soal` text NOT NULL,
  `jawaban` text NOT NULL,
  `sisa_waktu` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `jml_benar` int(5) NOT NULL,
  `jml_kosong` int(5) NOT NULL,
  `jml_salah` int(5) NOT NULL,
  `nilai` varchar(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(10) NOT NULL,
  `id_pengirim` varchar(30) NOT NULL,
  `id_penerima` varchar(30) NOT NULL,
  `tanggal` date NOT NULL,
  `isi_pesan` longtext NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `status_balas` enum('belum_dibalas','sudah_dibalas') DEFAULT 'belum_dibalas',
  `balasan_dari` int(11) DEFAULT NULL,
  `reply_to_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_pengirim`, `id_penerima`, `tanggal`, `isi_pesan`, `id_kelas`, `id_jurusan`, `status_balas`, `balasan_dari`, `reply_to_id`) VALUES
(1, '10.23.3918', '32011022564009', '2025-07-18', 'halo pak', 31, 12, 'sudah_dibalas', NULL, NULL),
(2, '32011022564009', '65', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(3, '32011022564009', '66', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(4, '32011022564009', '67', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(5, '32011022564009', '68', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(6, '32011022564009', '69', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(7, '32011022564009', '70', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(8, '32011022564009', '71', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(9, '32011022564009', '72', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(10, '32011022564009', '73', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(11, '32011022564009', '74', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(12, '32011022564009', '75', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(13, '32011022564009', '76', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(14, '32011022564009', '77', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(15, '32011022564009', '78', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(16, '32011022564009', '79', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(17, '32011022564009', '80', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'sudah_dibalas', NULL, NULL),
(18, '32011022564009', '81', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(19, '32011022564009', '82', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(20, '32011022564009', '83', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(21, '32011022564009', '84', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(22, '32011022564009', '85', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(23, '32011022564009', '86', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(24, '32011022564009', '87', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(25, '32011022564009', '88', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(26, '32011022564009', '89', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(27, '32011022564009', '90', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(28, '32011022564009', '91', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(29, '32011022564009', '92', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(30, '32011022564009', '93', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL),
(31, '32011022564009', '94', '2025-07-18', 'silahkan kerjakan ', 31, 12, 'belum_dibalas', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal`
--

CREATE TABLE `soal` (
  `id_soal` int(5) NOT NULL,
  `id_ujian` int(5) NOT NULL,
  `soal` text NOT NULL,
  `pilihan_1` text NOT NULL,
  `pilihan_2` text NOT NULL,
  `pilihan_3` text NOT NULL,
  `pilihan_4` text NOT NULL,
  `kunci` int(2) NOT NULL,
  `status` enum('Y','N') NOT NULL DEFAULT 'Y'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `soal`
--

INSERT INTO `soal` (`id_soal`, `id_ujian`, `soal`, `pilihan_1`, `pilihan_2`, `pilihan_3`, `pilihan_4`, `kunci`, `status`) VALUES
(260, 58, 'Apa itu brute force attack?', 'Serangan langsung ke server', 'Serangan dengan banyak password', 'Penyadapan data', 'Penyebaran malware', 2, 'Y'),
(259, 58, 'Fungsi dari enkripsi adalah?', 'Menyembunyikan IP', 'Menyembunyikan data', 'Menyaring traffic', 'Mempercepat koneksi', 2, 'Y'),
(258, 58, 'Manakah protokol yang aman?', 'HTTP', 'FTP', 'Telnet', 'HTTPS', 4, 'Y'),
(256, 58, 'Teknik mencuri data pengguna dengan web palsu?', 'Malware', 'DDoS', 'Phishing', 'Spoofing', 3, 'Y'),
(257, 58, 'Apa kepanjangan dari DDoS?', 'Distributed Data of System', 'Dual Data of Server', 'Distributed Denial of Service', 'Denied Distribution of Signal', 3, 'Y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` int(11) NOT NULL,
  `nama_lengkap` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `aktif` varchar(5) NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `nama_lengkap`, `username`, `password`, `aktif`, `foto`) VALUES
(1, 'Adminweb', 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Y', 'logo.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_guru`
--

CREATE TABLE `tb_guru` (
  `id_guru` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama_guru` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `foto` text,
  `status` varchar(5) NOT NULL,
  `date_created` date NOT NULL,
  `confirm` enum('Yes','No') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_guru`
--

INSERT INTO `tb_guru` (`id_guru`, `nik`, `nama_guru`, `email`, `password`, `foto`, `status`, `date_created`, `confirm`) VALUES
(27, '32011022564009', 'Abdul Choir, s.kom', 'abdulchoir@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'user.png', 'Y', '2025-05-20', 'Yes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jenistugas`
--

CREATE TABLE `tb_jenistugas` (
  `id_jenistugas` int(11) NOT NULL,
  `jenis_tugas` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_jenistugas`
--

INSERT INTO `tb_jenistugas` (`id_jenistugas`, `jenis_tugas`) VALUES
(1, 'INDIVIDU'),
(2, 'KELOMPOK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jenisujian`
--

CREATE TABLE `tb_jenisujian` (
  `id_jenis` int(11) NOT NULL,
  `jenis_ujian` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_jenisujian`
--

INSERT INTO `tb_jenisujian` (`id_jenis`, `jenis_ujian`) VALUES
(6, 'kuis'),
(7, 'uas'),
(12, 'uts');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_jurusan`
--

CREATE TABLE `tb_master_jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `jurusan` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_master_jurusan`
--

INSERT INTO `tb_master_jurusan` (`id_jurusan`, `jurusan`) VALUES
(12, 'Teknik Komputer Jaringan (Tkj)'),
(15, 'Pemasaran (Pm)'),
(17, 'perkantoran'),
(20, 'akuntansi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_kelas`
--

CREATE TABLE `tb_master_kelas` (
  `id_kelas` int(11) NOT NULL,
  `kelas` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_master_kelas`
--

INSERT INTO `tb_master_kelas` (`id_kelas`, `kelas`) VALUES
(30, 'kelas 10'),
(31, 'kelas 11'),
(33, 'kelas 12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_mapel`
--

CREATE TABLE `tb_master_mapel` (
  `id_mapel` int(11) NOT NULL,
  `mapel` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_master_mapel`
--

INSERT INTO `tb_master_mapel` (`id_mapel`, `mapel`) VALUES
(18, 'Matematika'),
(19, 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)'),
(20, 'Pendidikan Agama dan Budi Pekerti (PAI)'),
(21, 'Bahasa Indonesia'),
(23, 'Bahasa Inggris'),
(24, 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)'),
(26, 'Seni Budaya'),
(27, 'Keamanan Sistem Jaringan'),
(28, 'Sejarah Indonesia'),
(29, 'Bahasa Sunda');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_semester`
--

CREATE TABLE `tb_master_semester` (
  `id_semester` int(11) NOT NULL,
  `semester` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_master_semester`
--

INSERT INTO `tb_master_semester` (`id_semester`, `semester`) VALUES
(10, 'semester 1'),
(12, 'semester 2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_materi`
--

CREATE TABLE `tb_materi` (
  `id_materi` int(11) NOT NULL,
  `judul_materi` varchar(120) NOT NULL,
  `materi` text NOT NULL,
  `nama_file` varchar(120) NOT NULL,
  `tipe_file` varchar(20) NOT NULL,
  `ukuran_file` varchar(30) NOT NULL,
  `file` varchar(255) NOT NULL,
  `tgl_entry` date NOT NULL,
  `id_roleguru` int(11) NOT NULL,
  `public` enum('Y','N') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_materi`
--

INSERT INTO `tb_materi` (`id_materi`, `judul_materi`, `materi`, `nama_file`, `tipe_file`, `ukuran_file`, `file`, `tgl_entry`, `id_roleguru`, `public`) VALUES
(3, 'Keamanan Jaringan Komputer', '<p>BUAT CARA PENGINSTALAN MIKROTIK</p>\r\n', '1752402115', 'text', '0', '--', '2025-07-13', 2, 'Y'),
(4, 'VIDIO TENTANG CARA PENGINSTALAN MIKROTIK', '<div class="youtube-embed-wrapper" style="position:relative;padding-bottom:56.25%;padding-top:30px;height:0;overflow:hidden"><iframe allowfullscreen="" frameborder="0" height="200" src="https://www.youtube.com/embed/OMsGPKRLabM" style="position:absolute;top:0;left:0;width:100%;height:100%" width="300"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n', '1752402185', 'text', '0', '--', '2025-07-13', 2, 'Y'),
(7, 'Modul Jaringan Komputer', '', '1752404859', 'pdf', '1212136', '../vendor/file/PERANGKAT_1752404859.pdf', '2025-07-13', 2, 'Y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_roleguru`
--

CREATE TABLE `tb_roleguru` (
  `id_roleguru` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `id_semester` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_roleguru`
--

INSERT INTO `tb_roleguru` (`id_roleguru`, `id_guru`, `id_kelas`, `id_mapel`, `id_semester`, `id_jurusan`) VALUES
(2, 27, 31, 27, 10, 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(15) NOT NULL,
  `nama_siswa` varchar(20) NOT NULL,
  `jk` varchar(10) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` varchar(7) NOT NULL,
  `aktif` varchar(7) NOT NULL,
  `tingkat` varchar(20) NOT NULL,
  `foto` text,
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `confirm` enum('Yes','No') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data untuk tabel `tb_siswa`
--

INSERT INTO `tb_siswa` (`id_siswa`, `nis`, `nama_siswa`, `jk`, `password`, `status`, `aktif`, `tingkat`, `foto`, `id_kelas`, `id_jurusan`, `confirm`) VALUES
(65, '10.23.3904', 'ABUZAR GIFAREL', 'L', 'b391ff5017dd4fae8b1506bdabca3c47c9962541', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(66, '0079713719', 'ADE KHOYRUNISA', 'L', '3bbeef9e3d65198f335d02e473ca07ddd889e073', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(67, '3072873387', 'ALCHIKO MAHARADITYA', 'L', '0c1af32c9848aad63a221fc37fee76f49646f334', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(68, '10.23.3908', 'ANDIKA SETYAWAN', 'L', 'b265c1e2f028e6c0649b7ac89f05d70d196bef98', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(69, '10.23.3909', 'APRIYADI', 'L', 'b0505f2355d66451514e3ec3b94c6c724a6b4521', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(70, '10.23.3906', 'AQILA AZKA NUHA SYAM', 'L', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'Online', 'Y', '0', '1752933828-33.png', 31, 12, 'Yes'),
(71, '10.23.3910', 'AZI BUDIAWAN', 'L', 'cf1c5fe0075c1f9b3d0ea597f08cf90d141f22ab', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(72, '10.23.3911', 'BIMA ANWARI SAPUTRA', 'L', '0b617c36a81b36b60dbcc67293467c46df1cbd60', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(73, '10.23.3913', 'DANANG AL-MUGHNI SAP', 'L', '2cfb37cbe1d1f4aef46ef66b5e54277adbe8bbdb', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(74, '10.23.3914	', 'DELPIN ALBAIHAQI', 'L', 'aeb7e620f157da240e31954ccb053f234c4ae9d0', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(75, '10.23.3915', 'FAHRI RIDHO AL-HABSY', 'L', '543c9b8e2e1e25d207d0b1ec83bceb8fd2a8c7ed', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(76, '10.23.3916', 'FAISAL ADI SURYA', 'L', '631ab8ec20480de492d45d7204b4d1c098928ea3', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(77, '10.23.3917', 'GILANG RAMADHAN', 'L', '214c66e760003aade355397b7e99099efc773116', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(78, '10.23.3918', 'HAIKAL FILLAH', 'L', 'dbc4853c2465d310aa61a3f1ff87eba081316ad4', 'Online', 'Y', '0', NULL, 31, 12, 'Yes'),
(79, '10.23.3919', 'ILYAS AL HABSY', 'L', '1b9523306b0101eef685faee5020eee9a5fa3c6c', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(80, '10.23.3920', 'KANESA', 'L', 'f9fcf1d1f0cfe1ffbc5ea05fc61f0115159e76b5', 'Online', 'Y', '0', NULL, 31, 12, 'Yes'),
(81, '10.23.3921', 'M. ERZA ALFIANI', 'L', 'e1a5af815718c7bc2cdc0d022945cf5b75a41df3', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(82, '10.23.3937', 'M. IZZY AL FATIH', 'L', '71e0fb8be1f84239f1b7c05195c4d40af9feb4ab', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(83, '10.23.3938', 'M. RIZKI FAHLEPI', 'L', '1ee5f3bffb702974477b73d7558fb3ccd66c3362', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(84, '10.23.3922', 'MARIO', 'L', 'f18f0e7531fcf384b178e64b6d27def66ddf5fed', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(85, '10.23.3923', 'DINDA', 'P', 'f32803e914bf80fe9a087824011d3b5d157d959a', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(86, '10.23.3924', 'MOCHAMMAD DAVA AL HA', 'L', 'f018e10b4b446abd661c90494e34647042051cef', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(87, '10.23.3925', 'MUHAMAD ARYA FAHMAN', 'L', 'cf76d75376f696fdf723e0af4e104f8e6f40558a', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(88, '10.23.3926', 'MUHAMAD FAHRI AL FAH', 'L', '45199a52e647449c01ef6bf840a2e8bb6d81fe8d', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(89, '10.23.3927', 'MUHAMAD RIFALDO AGUS', 'L', '8e304bce43c43900dfec6e51b8a0f7b495771d16', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(90, '10.23.3928', 'MUHAMMAD ABDUL MAJID', 'L', '81a407fdcf4ddf3f9ba1161ab7734f6d7808ce54', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(91, '10.23.3929', 'MUHAMMAD ZIA ULHAQ', 'L', '4799dbe0e8392408a5004ebe0b8850d6c897dcfc', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(92, '10.23.3930', 'MUYASSAR FARRAS BAHR', 'L', '52aa2bcb2927c78a63bc334bffb0129e3d4f8424', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(93, '10.23.3931', 'RESTU ANDRIAN', 'L', '02a18f341357e37fa16924683e6206ac12b8f986', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(94, '10.23.3932', 'SALBIAH', 'P', '93030f6cec456bf38268d22c4d094b6078b742dd', 'off', 'Y', '0', NULL, 31, 12, 'Yes'),
(95, '2110111', 'khoirul ', 'L', '8d16c070bda3113bd42fb53708330495223cd1e7', 'off', 'Y', '0', NULL, 31, 12, 'Yes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tugas`
--

CREATE TABLE `tb_tugas` (
  `id_tugas` int(11) NOT NULL,
  `id_jenistugas` int(11) NOT NULL,
  `judul_tugas` varchar(100) NOT NULL,
  `isi_tugas` text NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` int(30) NOT NULL,
  `jml_anggota` int(30) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `id_semester` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_tugas`
--

INSERT INTO `tb_tugas` (`id_tugas`, `id_jenistugas`, `judul_tugas`, `isi_tugas`, `tanggal`, `waktu`, `jml_anggota`, `id_guru`, `id_mapel`, `id_semester`) VALUES
(43, 1, 'Keamanan Jaringan Komputer', '<h4 data-end="1119" data-start="1055"><strong data-end="1119" data-start="1060">1. Jelaskan pengertian dari Keamanan Jaringan Komputer!</strong></h4>\r\n\r\n<p data-end="1169" data-start="1120">Tuliskan dengan bahasa sendiri, minimal 100 kata.</p>\r\n', '2025-07-17', 3, 0, 27, 27, 10),
(44, 2, 'Keamanan Jaringan Komputer', '<h2 data-end="140" data-start="117"><strong data-end="138" data-start="120">TUGAS KELOMPOK</strong></h2>\r\n\r\n<p data-end="325" data-start="141"><strong data-end="160" data-start="141">Mata Pelajaran:</strong> Keamanan Jaringan Komputer<br data-end="190" data-start="187" />\r\n<strong data-end="200" data-start="190">Kelas:</strong> XI TKJ<br data-end="210" data-start="207" />\r\n<strong data-end="229" data-start="210">Jumlah Anggota:</strong> 5 orang per kelompok<br data-end="253" data-start="250" />\r\n<strong data-end="270" data-start="253">Bentuk Tugas:</strong> Laporan + Presentasi<br data-end="294" data-start="291" />\r\n<strong data-end="307" data-start="294">Deadline:</strong>&nbsp;3 hari</p>\r\n\r\n<hr data-end="330" data-start="327" />\r\n<h3 data-end="354" data-start="332"><strong data-end="352" data-start="336">Judul Tugas:</strong></h3>\r\n\r\n<p data-end="413" data-start="355"><strong data-end="413" data-start="355">Studi Kasus Keamanan Jaringan pada Instansi/Perusahaan</strong></p>\r\n\r\n<hr data-end="418" data-start="415" />\r\n<h3 data-end="443" data-start="420"><strong data-end="443" data-start="424">Petunjuk Tugas:</strong></h3>\r\n\r\n<ol data-end="814" data-start="445">\r\n	<li data-end="522" data-start="445">\r\n	<p data-end="522" data-start="448">Pilih salah satu tempat (contoh: sekolah, kantor, rumah sakit, kafe, dll).</p>\r\n	</li>\r\n	<li data-end="714" data-start="523">\r\n	<p data-end="556" data-start="526">Buat laporan sederhana berisi:</p>\r\n\r\n	<ul data-end="714" data-start="560">\r\n		<li data-end="615" data-start="560">\r\n		<p data-end="615" data-start="562">Profil jaringan (topologi, perangkat, akses internet)</p>\r\n		</li>\r\n		<li data-end="666" data-start="619">\r\n		<p data-end="666" data-start="621">Masalah/ancaman jaringan yang mungkin terjadi</p>\r\n		</li>\r\n		<li data-end="714" data-start="670">\r\n		<p data-end="714" data-start="672">Solusi atau pencegahan yang bisa dilakukan</p>\r\n		</li>\r\n	</ul>\r\n	</li>\r\n	<li data-end="776" data-start="715">\r\n	<p data-end="776" data-start="718">Buat 5&ndash;8 slide presentasi untuk dipaparkan di depan kelas.</p>\r\n	</li>\r\n	<li data-end="814" data-start="777">\r\n	<p data-end="814" data-start="780">Semua anggota wajib berkontribusi.</p>\r\n	</li>\r\n</ol>\r\n', '2025-07-17', 3, 5, 27, 27, 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tugas_siswa`
--

CREATE TABLE `tugas_siswa` (
  `id_tgssiswa` int(11) NOT NULL,
  `id_tugas` int(11) NOT NULL,
  `subjek` varchar(120) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `kelompok` text NOT NULL,
  `nama_file` varchar(120) NOT NULL,
  `tipe_file` varchar(30) NOT NULL,
  `ukuran_file` varchar(30) NOT NULL,
  `file` varchar(255) NOT NULL,
  `tgl_upload` date NOT NULL,
  `ket` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ujian`
--

CREATE TABLE `ujian` (
  `id_ujian` int(5) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `jml_soal` int(30) NOT NULL,
  `acak` varchar(100) NOT NULL,
  `tipe` int(1) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `id_semester` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ujian`
--

INSERT INTO `ujian` (`id_ujian`, `judul`, `tanggal`, `waktu`, `jml_soal`, `acak`, `tipe`, `id_jenis`, `id_guru`, `id_mapel`, `id_semester`) VALUES
(58, 'Keamanan Jaringan Komputer', '2025-07-18', '60:00:00', 5, 'tidak', 0, 6, 27, 27, 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `analisis`
--
ALTER TABLE `analisis`
  ADD PRIMARY KEY (`id_analisis`);

--
-- Indexes for table `kelas_tugas`
--
ALTER TABLE `kelas_tugas`
  ADD PRIMARY KEY (`id_klstugas`);

--
-- Indexes for table `kelas_ujian`
--
ALTER TABLE `kelas_ujian`
  ADD PRIMARY KEY (`id_klsujian`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `fk_reply_to` (`reply_to_id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id_soal`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_guru`
--
ALTER TABLE `tb_guru`
  ADD PRIMARY KEY (`id_guru`);

--
-- Indexes for table `tb_jenistugas`
--
ALTER TABLE `tb_jenistugas`
  ADD PRIMARY KEY (`id_jenistugas`);

--
-- Indexes for table `tb_jenisujian`
--
ALTER TABLE `tb_jenisujian`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indexes for table `tb_master_jurusan`
--
ALTER TABLE `tb_master_jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `tb_master_kelas`
--
ALTER TABLE `tb_master_kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `tb_master_mapel`
--
ALTER TABLE `tb_master_mapel`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `tb_master_semester`
--
ALTER TABLE `tb_master_semester`
  ADD PRIMARY KEY (`id_semester`);

--
-- Indexes for table `tb_materi`
--
ALTER TABLE `tb_materi`
  ADD PRIMARY KEY (`id_materi`),
  ADD KEY `id_roleguru` (`id_roleguru`);

--
-- Indexes for table `tb_roleguru`
--
ALTER TABLE `tb_roleguru`
  ADD PRIMARY KEY (`id_roleguru`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `id_mapel` (`id_mapel`),
  ADD KEY `id_semester` (`id_semester`),
  ADD KEY `id_jurusan` (`id_jurusan`);

--
-- Indexes for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `id_jurusan` (`id_jurusan`);

--
-- Indexes for table `tb_tugas`
--
ALTER TABLE `tb_tugas`
  ADD PRIMARY KEY (`id_tugas`);

--
-- Indexes for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  ADD PRIMARY KEY (`id_tgssiswa`);

--
-- Indexes for table `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id_ujian`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `analisis`
--
ALTER TABLE `analisis`
  MODIFY `id_analisis` int(100) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `kelas_tugas`
--
ALTER TABLE `kelas_tugas`
  MODIFY `id_klstugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
--
-- AUTO_INCREMENT for table `kelas_ujian`
--
ALTER TABLE `kelas_ujian`
  MODIFY `id_klsujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;
--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id_nilai` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=261;
--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_guru`
--
ALTER TABLE `tb_guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `tb_jenistugas`
--
ALTER TABLE `tb_jenistugas`
  MODIFY `id_jenistugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tb_jenisujian`
--
ALTER TABLE `tb_jenisujian`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `tb_master_jurusan`
--
ALTER TABLE `tb_master_jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `tb_master_kelas`
--
ALTER TABLE `tb_master_kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
--
-- AUTO_INCREMENT for table `tb_master_mapel`
--
ALTER TABLE `tb_master_mapel`
  MODIFY `id_mapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
--
-- AUTO_INCREMENT for table `tb_master_semester`
--
ALTER TABLE `tb_master_semester`
  MODIFY `id_semester` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `tb_materi`
--
ALTER TABLE `tb_materi`
  MODIFY `id_materi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `tb_roleguru`
--
ALTER TABLE `tb_roleguru`
  MODIFY `id_roleguru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;
--
-- AUTO_INCREMENT for table `tb_tugas`
--
ALTER TABLE `tb_tugas`
  MODIFY `id_tugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
--
-- AUTO_INCREMENT for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  MODIFY `id_tgssiswa` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id_ujian` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;
--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD CONSTRAINT `fk_reply_to` FOREIGN KEY (`reply_to_id`) REFERENCES `pesan` (`id_pesan`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `tb_materi`
--
ALTER TABLE `tb_materi`
  ADD CONSTRAINT `tb_materi_ibfk_1` FOREIGN KEY (`id_roleguru`) REFERENCES `tb_roleguru` (`id_roleguru`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_roleguru`
--
ALTER TABLE `tb_roleguru`
  ADD CONSTRAINT `tb_roleguru_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `tb_guru` (`id_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_roleguru_ibfk_2` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_master_jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_roleguru_ibfk_3` FOREIGN KEY (`id_kelas`) REFERENCES `tb_master_kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_roleguru_ibfk_4` FOREIGN KEY (`id_mapel`) REFERENCES `tb_master_mapel` (`id_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_roleguru_ibfk_5` FOREIGN KEY (`id_semester`) REFERENCES `tb_master_semester` (`id_semester`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
