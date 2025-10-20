<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
include '../../config/db.php'; // pastikan koneksi database

$file = $_FILES['excel']['tmp_name'];

try {
    $spreadsheet = IOFactory::load($file);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray(null, true, true, true); // ambil sebagai array

    $i = 1;
    $successCount = 0;

    foreach ($rows as $row) {
        if ($i > 2) { // Lewati 2 baris header pertama
            if (isset($row['B'], $row['C'], $row['D'], $row['E'], $row['F'], $row['G'], $row['H'])) {
                
                $soal   = mysqli_real_escape_string($con, $row['B']);
                $p1     = mysqli_real_escape_string($con, $row['C']);
                $p2     = mysqli_real_escape_string($con, $row['D']);
                $p3     = mysqli_real_escape_string($con, $row['E']);
                $p4     = mysqli_real_escape_string($con, $row['F']);
                $kunciH = strtolower(trim($row['G']));
                $status = mysqli_real_escape_string($con, $row['H']);
                $ujian_id = mysqli_real_escape_string($con, $_POST['ujian']);

                // Konversi huruf a/b/c/d jadi angka
                $mapKunci = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4];
                $kunci = isset($mapKunci[$kunciH]) ? $mapKunci[$kunciH] : 0;

                if ($kunci > 0) {
                    $query = "INSERT INTO soal 
                        (id_soal, id_ujian, soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, kunci, status) 
                        VALUES 
                        (NULL, '$ujian_id', '$soal', '$p1', '$p2', '$p3', '$p4', '$kunci', '$status')";

                    if (mysqli_query($con, $query)) {
                        $successCount++;
                    } else {
                        error_log("DB Error (baris $i): " . mysqli_error($con));
                    }
                }
            }
        }
        $i++;
    }

    if ($successCount > 0) {
        echo "<script>
            alert('$successCount soal berhasil diimport!');
            window.location='?page=ujian&act=soal&id={$_POST['ujian']}';
        </script>";
    } else {
        echo "<script>
            alert('Tidak ada data yang berhasil diimport. Periksa file Excel Anda.');
            window.location='?page=ujian&act=soal&id={$_POST['ujian']}';
        </script>";
    }

} catch (Exception $e) {
    echo "<script>
        alert('Error saat membaca file Excel: " . addslashes($e->getMessage()) . "');
        window.location='?page=ujian&act=soal&id={$_POST['ujian']}';
    </script>";
}
?>
