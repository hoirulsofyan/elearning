<?php 

// Menghapus ujian berdasarkan id yang diterima dari GET
$sql = mysqli_query($con, "DELETE FROM ujian WHERE id_ujian='$_GET[id]'");

if ($sql) {
    // Menghapus kelas ujian yang terkait
    $sql1 = mysqli_query($con, "DELETE FROM kelas_ujian WHERE id_ujian='$_GET[id]'");

    // Menghapus soal yang terkait dengan ujian
    $sql2 = mysqli_query($con, "DELETE FROM soal WHERE id_ujian='$_GET[id]'");

    $sql3 = mysqli_query($con, "DELETE FROM nilai WHERE id_ujian='$_GET[id]'");

    $sql4 = mysqli_query($con, "DELETE FROM analisis WHERE id_ujian='$_GET[id]'");

    // Cek apakah semua query berhasil
    if ($sql1 && $sql2 && $sql3 && $sql4) {
        echo "
        <script type='text/javascript'>
        setTimeout(function () {
            swal({
                title: 'Sukses',
                text:  'Data Telah Terhapus !',
                type: 'success',
                timer: 3000,
                showConfirmButton: true
            });     
        }, 10);  
        window.setTimeout(function(){ 
            window.location.replace('?page=ujian');
        }, 3000);   
        </script>";
    } else {
        // Jika ada kesalahan saat menghapus kelas ujian atau soal
        echo "
        <script type='text/javascript'>
        setTimeout(function () {
            swal({
                title: 'Gagal',
                text:  'Terjadi kesalahan saat menghapus data!',
                type: 'error',
                timer: 3000,
                showConfirmButton: true
            });     
        }, 10);  
        </script>";
    }
} else {
    // Jika ada kesalahan saat menghapus ujian
    echo "
    <script type='text/javascript'>
    setTimeout(function () {
        swal({
            title: 'Gagal',
            text:  'Terjadi kesalahan saat menghapus ujian!',
            type: 'error',
            timer: 3000,
            showConfirmButton: true
        });     
    }, 10);  
    </script>";
}

?>