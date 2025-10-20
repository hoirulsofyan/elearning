<?php
session_start();
include "../config/koneksi.php";

// Handler untuk balasan pesan
if (isset($_POST['sendMassage'])) {
    $tanggal = date('Y-m-d H:i:s'); // Tambahkan waktu untuk lebih spesifik
    $pengirim = mysqli_real_escape_string($mysqli, $_POST['pengirim']);
    $penerima = mysqli_real_escape_string($mysqli, $_POST['penerima']);
    $isi_pesan = mysqli_real_escape_string($mysqli, $_POST['isi_pesan']);
    $id_kelas = mysqli_real_escape_string($mysqli, $_POST['kelas']);
    $id_jurusan = mysqli_real_escape_string($mysqli, $_POST['jurusan']);
    $id_pesan_asli = mysqli_real_escape_string($mysqli, $_POST['status']);

    // Ambil nama siswa untuk prefix Re:
    $siswaData = mysqli_query($mysqli, "SELECT nama_siswa FROM tb_siswa WHERE nis = '$pengirim'");
    $siswa = mysqli_fetch_array($siswaData);
    $nama_siswa = mysqli_real_escape_string($mysqli, $siswa['nama_siswa']);
    $isi_pesan_balasan = "Re: $nama_siswa - $isi_pesan";

    // PERBAIKAN: Kirim balasan hanya ke guru yang mengirim pesan asli
    $send = mysqli_query($mysqli, "INSERT INTO pesan 
        (id_pengirim, id_penerima, tanggal, isi_pesan, id_kelas, id_jurusan, balasan_dari, status_balas, reply_to_id) 
        VALUES ('$pengirim', '$penerima', '$tanggal', '$isi_pesan_balasan', '$id_kelas', '$id_jurusan', '$id_pesan_asli', 'belum_dibalas', '$id_pesan_asli')");

    if ($send) {
        // Update status pesan asli
        mysqli_query($mysqli, "UPDATE pesan SET status_balas = 'sudah_dibalas' WHERE id_pesan = '$id_pesan_asli'");
        echo "<script>
            alert('Pesan balasan terkirim!');
            window.location='index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal mengirim pesan!');
            window.location='index.php?page=chat';
        </script>";
    }
}

// Handler untuk pesan baru
if (isset($_POST['sendMassageMassal'])) {
    $tanggal = date('Y-m-d H:i:s'); // Tambahkan waktu
    $id_pengirim = mysqli_real_escape_string($mysqli, $_POST['idpengirim']);
    $id_penerima = mysqli_real_escape_string($mysqli, $_POST['penerima']);
    $isi_pesan = mysqli_real_escape_string($mysqli, $_POST['pesan']);
    $id_kelas = mysqli_real_escape_string($mysqli, $_POST['idkelas']);
    $id_jurusan = mysqli_real_escape_string($mysqli, $_POST['idjurusan']);

    // PERBAIKAN: Cek duplikasi pesan lebih ketat dengan menambahkan waktu
    $cek = mysqli_query($mysqli, "SELECT id_pesan FROM pesan 
                                  WHERE id_pengirim = '$id_pengirim' 
                                  AND id_penerima = '$id_penerima' 
                                  AND DATE(tanggal) = CURDATE() 
                                  AND isi_pesan = '$isi_pesan'
                                  AND TIMESTAMPDIFF(MINUTE, tanggal, NOW()) < 5"); // Cek dalam 5 menit terakhir
    
    if (mysqli_num_rows($cek) == 0) {
        $insert = mysqli_query($mysqli, "INSERT INTO pesan 
            (id_pengirim, id_penerima, tanggal, isi_pesan, id_kelas, id_jurusan, status_balas) 
            VALUES ('$id_pengirim', '$id_penerima', '$tanggal', '$isi_pesan', '$id_kelas', '$id_jurusan', 'belum_dibalas')");
        
        if ($insert) {
            echo "<script>
                alert('Pesan berhasil dikirim!');
                window.location='index.php';
            </script>";
        } else {
            echo "<script>
                alert('Gagal mengirim pesan!');
                window.location='index.php?page=chat';
            </script>";
        }
    } else {
        echo "<script>
            alert('Pesan ini sudah dikirim dalam 5 menit terakhir!');
            window.location='index.php?page=chat';
        </script>";
    }
}

// PERBAIKAN: Handler untuk hapus pesan - hanya hapus pesan yang ditujukan untuk siswa ini
if (isset($_GET['act']) && $_GET['act'] == 'del' && isset($_GET['id'])) {
    $id_pesan = mysqli_real_escape_string($mysqli, $_GET['id']);
    $nis_siswa = mysqli_real_escape_string($mysqli, $_SESSION['nis']);

    // CRITICAL FIX: Hanya hapus pesan yang ditujukan untuk siswa yang login
    $delete = mysqli_query($mysqli, "DELETE FROM pesan 
                                    WHERE id_pesan = '$id_pesan' 
                                    AND id_penerima = '$nis_siswa'");

    if ($delete && mysqli_affected_rows($mysqli) > 0) {
        echo "<script>
            alert('Pesan berhasil dihapus!');
            window.location='index.php?page=chat';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus pesan atau Anda tidak memiliki izin untuk menghapus pesan ini!');
            window.location='index.php?page=chat';
        </script>";
    }
}

// TAMBAHAN: Handler untuk hapus semua pesan (opsional)
if (isset($_GET['act']) && $_GET['act'] == 'clear_all') {
    $nis_siswa = mysqli_real_escape_string($mysqli, $_SESSION['nis']);
    
    $delete_all = mysqli_query($mysqli, "DELETE FROM pesan 
                                        WHERE id_penerima = '$nis_siswa'");
    
    if ($delete_all) {
        echo "<script>
            alert('Semua pesan berhasil dihapus!');
            window.location='index.php?page=chat';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus pesan!');
            window.location='index.php?page=chat';
        </script>";
    }
}
?>