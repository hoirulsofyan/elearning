<?php
session_start();
include "../config/koneksi.php";

// Update student status and prepare data for the nilai table
mysqli_query($mysqli, "UPDATE tb_siswa SET status='mengerjakan' WHERE id_siswa='$_SESSION[id_siswa]'");

$rujian = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM ujian WHERE id_ujian='$_GET[ujian]'"));

if ($rujian['acak'] == 'acak') {
    $qsoal = mysqli_query($mysqli, "SELECT * FROM soal WHERE id_ujian='$_GET[ujian]' ORDER BY rand() LIMIT $rujian[jml_soal]");
} else {
    $qsoal = mysqli_query($mysqli, "SELECT * FROM soal WHERE id_ujian='$_GET[ujian]' ORDER BY id_soal LIMIT $rujian[jml_soal]");
}

$q2soal = mysqli_query($mysqli, "SELECT * FROM soal WHERE id_ujian='$_GET[ujian]' ORDER BY id_soal");

if (mysqli_num_rows($qsoal) == 0) die('<div class="alert alert-warning">Belum ada soal pada ujian ini</div>');

$arr_soal = array();
$arr_jawaban = array();
while ($rsoal = mysqli_fetch_array($qsoal)) {
    $arr_soal[] = $rsoal['id_soal'];
    $arr_jawaban[] = 0;
}
$soalid = array();
while ($r2soal = mysqli_fetch_array($q2soal)) {
    $soalid[] = $r2soal['id_soal'];
}

$acak_soal = implode(",", $arr_soal);
$jawaban = implode(",", $arr_jawaban);

// Insert data into nilai table if it doesn't exist
$qnilai = mysqli_query($mysqli, "SELECT * FROM nilai WHERE id_siswa='$_SESSION[id_siswa]' AND id_ujian='$_GET[ujian]'");
if (mysqli_num_rows($qnilai) < 1) {
    $jam = date("H:i:s");
    $jm1 = substr($jam, 0, 2);
    $mn1 = substr($jam, 3, 2);
    $dt1 = substr($jam, 6, 2);
    $waktu = date("$rujian[waktu]");
    $jm2 = substr($waktu, 0, 2);
    $mn2 = substr($waktu, 3, 2);
    $dt2 = substr($waktu, 6, 2);
    $jam12 = $jm2 + $jm1;
    $menit = $mn2 + $mn1;
    $detik = $dt1;
    if ($menit > 60) {
        $hr = $jam12 + 1;
        $mn = $menit - 60;
    } else {
        $hr = $jam12;
        $mn = $menit;
    }

    $waktuselesai = date("$hr:$mn:$detik");

    mysqli_query($mysqli, "INSERT INTO nilai SET 
        id_siswa='$_SESSION[id_siswa]', 
        id_ujian='$_GET[ujian]', 
        acak_soal='$acak_soal', 
        jawaban='$jawaban', 
        sisa_waktu='$waktu', 
        waktu_selesai='$waktuselesai', 
        jml_benar='0', 
        jml_kosong='0', 
        jml_salah='0', 
        nilai='0'");

    $kls = $soalid;
    foreach ($kls as $kelas) {
        mysqli_query($mysqli, "INSERT INTO analisis SET id_siswa='$_SESSION[id_siswa]',id_ujian='$_GET[ujian]', id_soal='$kelas', jawaban='0'");
    }
} else {
    $nil = mysqli_fetch_array($qnilai);

    $jam = date("H:i:s");
    $jm1 = substr($jam, 0, 2);
    $mn1 = substr($jam, 3, 2);
    $dt1 = substr($jam, 6, 2);

    $selesai = date("$nil[waktu_selesai]");
    $jm2 = substr($selesai, 0, 2);
    $mn2 = substr($selesai, 3, 2);
    $dt2 = substr($selesai, 6, 2);

    $mulai = mktime($jm1, $mn1, $dt1);
    $selesai = mktime($jm2, $mn2, $dt2);

    $lama = $selesai - $mulai;

    $hr = (int) ($lama / 3600);
    $mn = (int) (($lama - ($hr * 3600)) / 60);
    $sc = $lama - ($hr * 3600) - ($mn * 60);

    if ($mn < 0) {
        mysqli_query($mysqli, "UPDATE nilai SET sisa_waktu = '00:00:01' WHERE id_siswa='$_SESSION[id_siswa]' AND id_ujian='$_GET[ujian]'");
    } else {
        mysqli_query($mysqli, "UPDATE nilai SET sisa_waktu = '$hr:$mn:$sc' WHERE id_siswa='$_SESSION[id_siswa]' AND id_ujian='$_GET[ujian]'");
    }
}

// Display subject title and remaining time
$qnilai = mysqli_query($mysqli, "SELECT * FROM nilai WHERE id_siswa='$_SESSION[id_siswa]' AND id_ujian='$_GET[ujian]'");
$rnilai = mysqli_fetch_array($qnilai);
$sisa_waktu = explode(":", $rnilai['sisa_waktu']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Online</title>
    <script type="text/javascript" src="js/ujian.js"></script>
    <script type="text/javascript" src="js/jquery.countdownTimer.js"></script>
    <script src="js/kakyusuf.js"></script>
    <script src="../vendor/ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
        }

        .header {
            background-color: #336898;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .main {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            width: 100%;
        }

        .flex-putih, .flex-abu {
            font-size: 1rem;
            font-weight: bold;
        }

        .flex-item {
            background-color: #06C;
            padding: 5px 10px;
            border-radius: 5px;
            flex-grow: 1;
            text-align: center;
        }

        .flex-biru {
            background-color: #336898;
            padding: 5px;
            border-radius: 5px;
        }

        #h_timer {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .blok-soal {
            display: none;
            background-color: white;
            margin: 10px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .blok-soal.active {
            display: block;
        }

        .fontlembarsoal {
            background-color: #f0efef;
            padding: 10px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 5px;
        }

        .soal {
            font-size: 1.2rem;
            margin-bottom: 15px;
        }

        .pilihanjawaban {
            font-size: 1rem;
            padding: 10px 0;
        }

        .huruf {
            font-size: 1rem;
            margin-right: 10px;
            cursor: pointer;
        }

        input[type="radio"] {
            margin-right: 5px;
        }

        .kakisoal {
            background-color: white;
            padding: 10px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .container1 {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            color: white;
            display: inline-block;
            text-align: center;
        }

        .btn-prev {
            background-color: #999;
        }

        .btn-next {
            background-color: #336898;
        }

        .btn-danger {
            background-color: #e46f69;
        }

        #slideMenu {
            position: fixed;
            right: 0;
            top: 80px;
            width: 300px;
            background-color: #efefef;
            z-index: 20;
            transition: right 0.3s ease;
            border-left: 1px solid #ccc;
        }

        #slideMenu.closed {
            right: -300px;
        }

        .contente {
            margin: 10px;
            padding: 15px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            max-height: 70vh;
            overflow-y: auto;
        }

        #slideMenu a.toggleBtn {
            position: absolute;
            left: -50px;
            top: 10px;
            background-color: #e46f69;
            color: white;
            padding: 10px;
            border-radius: 5px 0 0 5px;
            cursor: pointer;
        }

        #container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .item {
            width: 50px;
            height: 50px;
            background-color: #313132;
            color: white;
            border: 1px solid #313132;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            position: relative;
            cursor: pointer;
        }

        .ijo {
            background-color: #008000;
            border-color: #008000;
        }

        .yellow {
            background-color: #eaca08;
            border-color: #eaca08;
        }

        .biru {
            background-color: #336898;
            border-color: #336898;
        }

        .noti-jawab {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: white;
            color: #313132;
            border: 1px solid #313132;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .main {
                flex-direction: column;
                align-items: stretch;
            }

            .flex-item, .flex-biru, .flex-putih, .flex-abu {
                width: 100%;
                text-align: center;
                margin-bottom: 5px;
            }

            #slideMenu {
                width: 200px;
            }

            #slideMenu.closed {
                right: -200px;
            }

            #slideMenu a.toggleBtn {
                left: -40px;
            }

            .contente {
                max-height: 50vh;
            }

            .soal, .pilihanjawaban {
                font-size: 1rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            .fontlembarsoal {
                font-size: 0.9rem;
            }

            .soal {
                font-size: 0.9rem;
            }

            .pilihanjawaban {
                font-size: 0.8rem;
            }

            .item {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .noti-jawab {
                width: 20px;
                height: 20px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <li class="header">
        <div class="main">
            <span class="flex-putih">Pelajaran:</span>
            <span class="flex-item"><?php echo $rujian['judul']; ?></span>
            <span class="flex-biru"><div id="h_timer"></div></span>
            <span class="flex-abu">Sisa Waktu</span>
        </div>
    </li>

    <input type="hidden" id="ujian" value="<?php echo $_GET['ujian']; ?>">
    <input type="hidden" id="jam" value="<?php echo $sisa_waktu[0]; ?>">
    <input type="hidden" id="menit" value="<?php echo $sisa_waktu[1]; ?>">
    <input type="hidden" id="detik" value="<?php echo $sisa_waktu[2]; ?>">

    <div id="picture">
        <?php
        $arr_soal = explode(",", $rnilai['acak_soal']);
        $arr_jawaban = explode(",", $rnilai['jawaban']);
        $arr_class = array();

        for ($s = 0; $s < count($arr_soal); $s++) {
            $rsoal = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM soal WHERE id_soal='$arr_soal[$s]'"));
            $no = $s + 1;
            $soal = str_replace("../media", "../media", $rsoal['soal']);
            $active = ($no == 1) ? "active" : "";
            ?>
            <div class="blok-soal soal-<?php echo $no; ?> <?php echo $active; ?>">
                <div class="fontlembarsoal">
                    <span id="hurufsoal">Soal Nomor: <a id="jfontsize-d2" style="text-decoration: none; cursor: pointer;"> <?php echo $no; ?> </a></span>
                </div>
                <div id="lembaran">
                    <div id="lembaransoal">
                        <div class="cc-selector">
                            <p class="soal"><?php echo $soal; ?></p><br>
                            <table cellspacing="0" cellpadding="0" border="0">
                                <?php
                                $arr_pilihan = array();
                                $arr_pilihan[] = array("no" => 1, "pilihan" => $rsoal['pilihan_1']);
                                $arr_pilihan[] = array("no" => 2, "pilihan" => $rsoal['pilihan_2']);
                                $arr_pilihan[] = array("no" => 3, "pilihan" => $rsoal['pilihan_3']);
                                $arr_pilihan[] = array("no" => 4, "pilihan" => $rsoal['pilihan_4']);
                                $arr_huruf = array("A", "B", "C", "D");
                                $arr_class[$no] = ($arr_jawaban[$s] != 0) ? "ijo" : "";

                                for ($i = 0; $i < 4; $i++) {
                                    $checked = ($arr_jawaban[$s] == $arr_pilihan[$i]['no']) ? "checked" : "";
                                    $pilihan = str_replace("../media", "../media", $arr_pilihan[$i]['pilihan']);
                                    $pilihan = str_replace("p>", "b>", $arr_pilihan[$i]['pilihan']);
                                    ?>
                                    <tr>
                                        <td valign="top">
                                            <input type="radio" name="jawab-<?php echo $no; ?>" id="huruf-<?php echo $no . '-' . $i; ?>" <?php echo $checked; ?>>
                                            <label for="huruf-<?php echo $no . '-' . $i; ?>" class="huruf" onclick="kirim_jawaban(<?php echo $s; ?>, <?php echo $arr_pilihan[$i]['no']; ?>)"><?php echo $arr_huruf[$i]; ?></label>
                                        </td>
                                        <td class="pilihanjawaban" valign="top"><?php echo $pilihan; ?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="kakisoal">
                    <section class="page-section soal-navigation">
                        <div class="container1">
                            <?php
                            $sebelumnya = $no - 1;
                            if ($no != 1) {
                                ?>
                                <div><a onclick="tampil_soal(<?php echo $sebelumnya; ?>)">
                                    <button class="btn btn-prev"><i class="fa fa-chevron-circle-left"></i> SOAL SEBELUMNYA</button>
                                </a></div>
                                <?php
                            }

                            $berikutnya = $no + 1;
                            if ($no != count($arr_soal)) {
                                ?>
                                <div><a onclick="tampil_soal(<?php echo $berikutnya; ?>)">
                                    <button class="btn btn-next"><i class="fa fa-chevron-circle-right"></i> SOAL BERIKUTNYA</button>
                                </a></div>
                                <?php
                            } else {
                                ?>
                                <div><a onclick="selesai()">
                                    <button class="btn btn-danger"><i class="fa fa-check-circle-o"></i> SELESAI</button>
                                </a></div>
                                <?php
                            }
                            ?>
                        </div>
                    </section>
                </div>
            </div>
            <?php
        }
        ?>
    </div>


        <div class="contente">
            <div id="container">
                <?php
                $arr_huruf = array("", "A", "B", "C", "D", "E");
                for ($j = 1; $j <= $s; $j++) {
                    $n = $j - 1;
                    $lk = $arr_jawaban[$n];
                    ?>
                    <a onclick="tampil_soal(<?php echo $j; ?>)" class="item item-<?php echo $j; ?> <?php echo $arr_class[$j]; ?>" id="tombil">
                        <div id="kotakz<?php echo $j; ?>">
                            <p><?php echo $j; ?></p>
                            <div class="noti-jawab"><span id="pilja<?php echo $j; ?>"><?php echo $arr_huruf[$lk]; ?></span></div>
                        </div>
                    </a>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal-selesai" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Konfirmasi</h4>
                </div>
                <form onsubmit="return selesai_ujian(<?php echo $_GET['ujian']; ?>)">
                    <div class="modal-body">
                        <p>Terimakasih telah berpartisipasi dalam tes ini.<br>Silahkan klik tombol <b>SELESAI</b> untuk mengakhiri test.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" onclick="return selesai_ujian(<?php echo $_GET['ujian']; ?>)">SELESAI</button>
                        <button type="submit" class="btn btn-danger" data-dismiss="modal">TIDAK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>