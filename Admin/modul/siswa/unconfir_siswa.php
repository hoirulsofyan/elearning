<?php
// Pastikan untuk menyertakan file koneksi database
include 'koneksi.php'; // Sesuaikan dengan nama file koneksi Anda

// Pastikan $_GET['id'] telah disanitasi untuk mencegah SQL Injection
$id_siswa = mysqli_real_escape_string($con, $_GET['id']);

// Query untuk menolak akun dengan status 'N' dan mengonfirmasi 'Yes'
$update = mysqli_query($con, "UPDATE tb_siswa SET status='N', confirm='Yes' WHERE id_siswa='$id_siswa'") or die(mysqli_error($con));

// Jika berhasil, hapus data siswa dari database
if ($update) {
    $delete = mysqli_query($con, "DELETE FROM tb_siswa WHERE id_siswa='$id_siswa'") or die(mysqli_error($con));
    if ($delete) {
        echo "
        <script type='text/javascript'>
        setTimeout(function () {
        swal({
            title: 'SUKSES',
            text:  'Akun ditolak dan data dihapus',
            type: 'success',
            timer: 3000,
            showConfirmButton: true
        });     
        }, 10);  
        window.setTimeout(function(){ 
            window.location.replace('index.php');
        }, 3000);   
        </script>";
    }
} else {
    echo "
    <script type='text/javascript'>
    swal({
        title: 'ERROR',
        text: 'Gagal menolak akun',
        type: 'error',
        showConfirmButton: true
    });
    </script>";
}
?>
