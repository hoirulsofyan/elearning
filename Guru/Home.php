<?php
// Pertama, kita perlu menambah kolom 'status_balas' di tabel pesan
// ALTER TABLE pesan ADD COLUMN status_balas ENUM('belum_dibalas', 'sudah_dibalas') DEFAULT 'belum_dibalas';
// ALTER TABLE pesan ADD COLUMN balasan_dari INT(11) DEFAULT NULL;

// jumlah mapel yg diampu
$mapel = mysqli_num_rows(mysqli_query($con, "SELECT id_mapel FROM tb_roleguru WHERE id_guru='$sesi' "));
//perangkat
$perangkat = mysqli_num_rows(mysqli_query($con, "SELECT id_tugas FROM tb_tugas WHERE id_guru='$sesi' "));

// materi
$materi = mysqli_num_rows(mysqli_query($con, "SELECT id_materi FROM tb_materi
   INNER JOIN tb_roleguru ON tb_materi.id_roleguru=tb_roleguru.id_roleguru
 WHERE tb_roleguru.id_guru='$sesi' "));
// ujian
$objektif = mysqli_num_rows(mysqli_query($con, "SELECT id_ujian FROM ujian WHERE id_guru='$sesi' "));
$ujian = $objektif + $essay;

?>
<div class="content-wrapper">
    <h3>
        <b>Dashboard</b>
        <small class="text-muted">/
            Guru
        </small>
    </h3>
    <hr>
    <div class="row">
        <div class="col-md-9 col-xs-12">

            <div class="row">
                <!-- Card statistik dashboard tetap sama -->
                <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 grid-margin stretch-card">
                    <div class="card card-statistics" style="background-color: #00BCD4;border-radius: 10px;">
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="float-left">
                                    <i class="fa fa-globe icon-lg"></i>
                                </div>
                                <div class="float-right">
                                    <p class="card-text text-right font-weight-bold">Jumlah Pelajaran</p>
                                    <div class="fluid-container">
                                        <h3 class="card-title font-weight-bold text-center mb-0"><?= $mapel; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <a href="?page=mapel" class="text-white"><i class="fa fa-chevron-circle-right text-white"
                                    aria-hidden="true"></i> Views</a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 grid-margin stretch-card">
                    <div class="card card-statistics" style="background-color: #9C27B0;border-radius: 10px;">
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="float-left">
                                    <i class="fa fa-file-text-o icon-lg text-white"></i>
                                </div>
                                <div class="float-right">
                                    <p class="card-text text-right font-weight-bold text-white">Jumlah Tugas</p>
                                    <div class="fluid-container">
                                        <h3 class="card-title font-weight-bold text-center mb-0 text-white">
                                            <?= $perangkat; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <a href="?page=tugas&act=view" class="text-white"><i class="fa fa-chevron-circle-right text-white" aria-hidden="true"></i> Views</a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 grid-margin stretch-card">
                    <div class="card card-statistics" style="background-color: #FF5722;border-radius: 10px;">
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="float-left">
                                    <i class="fa fa-file-text-o icon-lg text-white"></i>
                                </div>
                                <div class="float-right">
                                    <p class="card-text text-right font-weight-bold text-white">Jumlah Materi</p>
                                    <div class="fluid-container">
                                        <h3 class="card-title font-weight-bold text-center mb-0 text-white">
                                            <?= $materi; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <a href="?page=materi" class="text-white"><i class="fa fa-chevron-circle-right text-white"
                                    aria-hidden="true"></i> Views</a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 grid-margin stretch-card">
                    <div class="card card-statistics" style="background-color: #AF1515;border-radius: 10px;">
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="float-left">
                                    <i class="fa fa-pencil icon-lg text-white"></i>
                                </div>
                                <div class="float-right">
                                    <p class="card-text text-right font-weight-bold text-white">Jumlah Ujian</p>
                                    <div class="fluid-container">
                                        <h3 class="card-title font-weight-bold text-center mb-0 text-white">
                                            <?= $ujian; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <a href="?page=ujian" class="text-white"><i class="fa fa-chevron-circle-right text-white"
                                    aria-hidden="true"></i> Views</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- info materi -->
                <?php
                $tgl = date('Y-m-d');
                $mtri = mysqli_query($con, "SELECT * FROM tb_materi 
                INNER JOIN tb_roleguru ON tb_materi.id_roleguru=tb_roleguru.id_roleguru
                INNER JOIN tb_master_kelas ON tb_roleguru.id_kelas=tb_master_kelas.id_kelas
                INNER JOIN tb_master_mapel ON tb_roleguru.id_mapel=tb_master_mapel.id_mapel
                INNER JOIN tb_master_jurusan ON tb_roleguru.id_jurusan=tb_master_jurusan.id_jurusan
                WHERE tb_roleguru.id_guru='$sesi' AND tb_materi.public='Y' AND tb_materi.tgl_entry='$tgl'");
                foreach ($mtri as $mtr) { ?>
                    <div class="col-md-10">
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                            <strong>Info!</strong> Anda telah Membagikan Materi <b><?= $mtr['mapel'] ?></b> Untuk Kelas
                            <b><?= $mtr['kelas'] ?>-<?= $mtr['jurusan'] ?></b>
                            <?php
                            if ($mtr['public'] == 'Y') {
                                echo "<a href='?page=materi&act=activate&id=$mtr[id_materi]&status=$mtr[public]'>Klik disini</a>";
                            } else {
                                echo "<a href='?page=materi&act=activate&id=$mtr[id_materi]&status=$mtr[public]'>Klik disini</a>";
                            }
                            ?>
                            untuk Membatalkan !
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Chat Box dengan sistem pembatasan balasan -->
        <div class="col-md-3 col-xs-12 wrap"
            style="background-color:#F5F5F5;border-radius:20px; overflow:scroll;height:600px;">
            <div class="mt-3">
                <h4><b><i class="fa fa-wechat text-success"></i></b> <b class="text-success">Chat</b> Box</h4>
                <hr>

                <?php
                // Tampilkan Role Guru
                $roleGuru = mysqli_query($con, "SELECT * FROM tb_roleguru WHERE id_guru='$sesi' GROUP BY id_kelas") or die(mysqli_error($con));
                foreach ($roleGuru as $rg) {

                    // Query pesan yang belum dibalas atau pesan terbaru dari siswa
                    $query_daftar_pesan = mysqli_query($con, "SELECT P.*, M.nis, M.nama_siswa, M.foto, M.id_kelas, M.id_jurusan,
    CASE WHEN P.status_balas = 'sudah_dibalas' THEN 'disabled' ELSE 'enabled' END as reply_status
    FROM pesan P 
    INNER JOIN tb_siswa M ON P.id_pengirim = M.nis 
    WHERE P.id_penerima = '$data[nik]' 
    AND P.id_kelas = '$rg[id_kelas]' 
    AND P.id_jurusan = '$rg[id_jurusan]'
    AND (P.status_balas = 'belum_dibalas' OR P.status_balas IS NULL)
    ORDER BY P.id_pesan DESC");

                    while ($daftar_pesan = mysqli_fetch_array($query_daftar_pesan)) {
                        $kelas = mysqli_query($con, "SELECT kelas FROM tb_master_kelas WHERE id_kelas='$daftar_pesan[id_kelas]' ");
                        $jurusan = mysqli_query($con, "SELECT jurusan FROM tb_master_jurusan WHERE id_jurusan='$daftar_pesan[id_jurusan]' ");

                        foreach ($kelas as $kls) {
                            foreach ($jurusan as $jrs) {
                                // Cek apakah pesan ini sudah dibalas
                                $cek_balasan = mysqli_query($con, "SELECT COUNT(*) as sudah_balas FROM pesan 
                WHERE balasan_dari = '$daftar_pesan[id_pesan]' 
                AND id_pengirim = '$data[nik]'");
                                $result_cek = mysqli_fetch_array($cek_balasan);
                                $sudah_dibalas = $result_cek['sudah_balas'] > 0;
                ?>

                                <div class="alert alert-info alert-dismissible" role="alert">
                                    <a href="?page=chat&act=del&id=<?php echo $daftar_pesan['id_pesan']; ?>" class="close">
                                        <i class="fa fa-trash text-danger" style="font-size: 16px;"></i>
                                    </a>
                                    <strong><?php echo htmlspecialchars($daftar_pesan['nama_siswa'], ENT_QUOTES, 'UTF-8'); ?></strong> Kelas
                                    (<?php echo htmlspecialchars($kls['kelas'], ENT_QUOTES, 'UTF-8'); ?>-<?php echo htmlspecialchars($jrs['jurusan'], ENT_QUOTES, 'UTF-8'); ?>)
                                    <em style="font-size: 10px;"><?php echo date('d-m-Y', strtotime($daftar_pesan['tanggal'])); ?></em>

                                    <?php if ($sudah_dibalas): ?>
                                        <span class="badge badge-success" style="font-size: 9px;">Sudah Dibalas</span>
                                    <?php endif; ?>

                                    <br><?php echo htmlspecialchars($daftar_pesan['isi_pesan'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <?php if (!$sudah_dibalas): ?>
                                    <p>
                                        <a href="" class="btn btn-light text-success" data-toggle="modal"
                                            data-target="#Apply<?php echo $daftar_pesan['id_pengirim']; ?>">
                                            <i class="fa fa-angle-double-right"></i> Balas
                                        </a>
                                    </p>
                                <?php else: ?>
                                    <p>
                                        <button class="btn btn-secondary" disabled>
                                            <i class="fa fa-check"></i> Sudah Dibalas
                                        </button>
                                        <small class="text-muted">Menunggu pesan baru dari siswa</small>
                                    </p>
                                <?php endif; ?>

                                <!-- Modal Detail Balas Pesan -->
                                <?php if (!$sudah_dibalas): ?>
                                    <div class="modal fade" id="Apply<?php echo $daftar_pesan['id_pengirim']; ?>" tabindex="-1"
                                        role="dialog" aria-labelledby="myModalLabel">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"> <b><i class="fa fa-wechat"></i> Balas Pesan</b> </h4>
                                                </div>
                                                <form action="" method="post">
                                                    <div class="modal-body">
                                                        <p>
                                                            <?php
                                                            $filePath = '../vendor/images/img_Siswa/' . basename(isset($daftar_pesan['foto']) ? $daftar_pesan['foto'] : '');
                                                            $defaultImg = '../vendor/images/imgdata_Siswa/usersiswa.png';
                                                            $imgSrc = (isset($daftar_pesan['foto']) && !empty($daftar_pesan['foto']) && file_exists($filePath))
                                                                ? htmlspecialchars($filePath, ENT_QUOTES, 'UTF-8')
                                                                : $defaultImg;
                                                            ?>
                                                            <img src="<?= $imgSrc; ?>" style="width: 50px; height: 50px; border-radius: 100%;" alt="Foto Siswa">
                                                            <strong><?= htmlspecialchars(isset($daftar_pesan['nama_siswa']) ? $daftar_pesan['nama_siswa'] : 'Nama Tidak Tersedia', ENT_QUOTES, 'UTF-8'); ?></strong>
                                                        </p>
                                                        <div style="background-color: #fff;padding: 6px;border-radius: 10px;">
                                                            <p><?php echo htmlspecialchars($daftar_pesan['isi_pesan'], ENT_QUOTES, 'UTF-8'); ?></p>
                                                        </div>
                                                        <p></p>
                                                        <div class="form-group">
                                                            <input type="hidden" name="pengirim" value="<?php echo $data['nik']; ?>">
                                                            <input type="hidden" name="id_pesan_asli" value="<?php echo $daftar_pesan['id_pesan']; ?>">
                                                            <input type="hidden" name="penerima" value="<?php echo $daftar_pesan['nis']; ?>">
                                                            <input type="hidden" name="kelas" value="<?php echo $daftar_pesan['id_kelas']; ?>">
                                                            <input type="hidden" name="jurusan" value="<?php echo $daftar_pesan['id_jurusan']; ?>">
                                                            <input type="hidden" name="reply_to_id" value="<?php echo $daftar_pesan['id_pesan']; ?>">
                                                            <input type="hidden" name="nama_siswa" value="<?php echo htmlspecialchars($daftar_pesan['nama_siswa'], ENT_QUOTES, 'UTF-8'); ?>">

                                                            <?php $editorId = 'ckeditor_' . $daftar_pesan['id_pengirim']; ?>
                                                            <textarea name="isi_pesan" id="<?php echo $editorId; ?>" class="form-control" rows="5"
                                                                placeholder="Tulis Pesan"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('<?php echo $editorId; ?>');
                                                            </script>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                                        <button name="sendMassage" type="submit" class="btn btn-info">
                                                            <i class="fa fa-send"></i> Kirim Pesan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                    <?php
                            }
                        }
                    }
                    ?>
                <?php } ?>

                <!-- Form Kirim Pesan Massal tetap sama -->
                <form action="" method="post">
                    <div class="form-group">
                        <label><strong>Kirim Ke</strong></label>
                        <select class="form-control" name="id_roleguru" onchange="cek_database()" id="id_roleguru"
                            style="font-weight: bold;font-size: 16px; border-radius: 10px;" required>
                            <option value="">Pilih Kelas dan Jurusan</option>
                            <?php
                            $sqlMapel = mysqli_query($con, "SELECT * FROM tb_roleguru
                            INNER JOIN tb_master_kelas ON tb_roleguru.id_kelas=tb_master_kelas.id_kelas
                            INNER JOIN tb_master_jurusan ON tb_roleguru.id_jurusan=tb_master_jurusan.id_jurusan
                            WHERE tb_roleguru.id_guru='$sesi' 
                            GROUP BY tb_roleguru.id_kelas, tb_roleguru.id_jurusan");

                            while ($mapel = mysqli_fetch_array($sqlMapel)) {
                                echo "<option value='$mapel[id_roleguru]'>Kelas $mapel[kelas] - $mapel[jurusan]</option>";
                            }
                            ?>
                        </select>
                        <input type="hidden" name="idkelas" id="id_kelas">
                        <input type="hidden" name="idjurusan" id="id_jurusan">
                    </div>

                    <div class="form-group">
                        <input type="hidden" name="idpengirim" value="<?= htmlspecialchars($data['nik']); ?>">
                        <label><strong>Pesan</strong></label>
                        <textarea name="pesan" class="form-control" rows="5" placeholder="Tulis pesan..." required></textarea>
                    </div>

                    <div class="form-group">
                        <button name="sendMassageMassal" type="submit"
                            style="background-color: rgb(0, 123, 255); /* warna biru Bootstrap */
         color: white;
         border: none;
         padding: 8px 16px;
         border-radius: 5px;
         font-size: 14px;
         cursor: pointer;">
                            <i class="fa fa-paper-plane"></i> Kirim
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php
// Kirim pesan balasan
if (isset($_POST['sendMassage'])) {
    $tanggal = date('Y-m-d');
    $nama_siswa = mysqli_real_escape_string($con, $_POST['nama_siswa']);
    $isi_pesan = mysqli_real_escape_string($con, $_POST['isi_pesan']);

    $isi_pesan_balasan = "Re: $nama_siswa $isi_pesan";

    $send = mysqli_query($con, "INSERT INTO pesan (
        id_pesan, id_pengirim, id_penerima, tanggal, isi_pesan, id_kelas, id_jurusan, balasan_dari, status_balas, reply_to_id
    ) VALUES (
        NULL, 
        '" . mysqli_real_escape_string($con, $_POST['pengirim']) . "', 
        '" . mysqli_real_escape_string($con, $_POST['penerima']) . "', 
        '$tanggal', 
        '$isi_pesan_balasan', 
        '" . mysqli_real_escape_string($con, $_POST['kelas']) . "', 
        '" . mysqli_real_escape_string($con, $_POST['jurusan']) . "', 
        '" . mysqli_real_escape_string($con, $_POST['id_pesan_asli']) . "', 
        'sudah_dibalas', 
        '" . mysqli_real_escape_string($con, $_POST['reply_to_id']) . "'
    )");

    if ($send) {
        mysqli_query($con, "UPDATE pesan SET status_balas = 'sudah_dibalas' WHERE id_pesan = '" . mysqli_real_escape_string($con, $_POST['id_pesan_asli']) . "'");

        echo "<script>
            alert('Pesan berhasil dikirim! Anda tidak dapat membalas lagi hingga ada pesan baru dari siswa.');
            window.location='index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal mengirim pesan!');
            window.location='index.php';
        </script>";
    }
}

// Kirim pesan massal
if (isset($_POST['sendMassageMassal'])) {
    $tanggal = date('Y-m-d');
    $idpengirim = mysqli_real_escape_string($con, $_POST['idpengirim']);
    $pesan = mysqli_real_escape_string($con, $_POST['pesan']);
    $idkelas = mysqli_real_escape_string($con, $_POST['idkelas']);
    $idjurusan = mysqli_real_escape_string($con, $_POST['idjurusan']);

    // Ambil semua siswa berdasarkan kelas dan jurusan
    $result = mysqli_query($con, "SELECT id_siswa FROM tb_siswa WHERE id_kelas='$idkelas' AND id_jurusan='$idjurusan'");

    while ($row = mysqli_fetch_array($result)) {
        $id_penerima = $row['id_siswa'];
        mysqli_query($con, "INSERT INTO pesan (
            id_pesan, id_pengirim, id_penerima, tanggal, isi_pesan, id_kelas, id_jurusan
        ) VALUES (
            NULL, '$idpengirim', '$id_penerima', '$tanggal', '$pesan', '$idkelas', '$idjurusan'
        )");
    }

    echo "<script>
        alert('Pesan massal berhasil dikirim ke semua siswa di kelas dan jurusan tersebut!');
        window.location='index.php';
    </script>";
}
?>