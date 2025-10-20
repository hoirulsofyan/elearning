<div class="content-wrapper">
    <h4><b>Tugas</b> <small class="text-muted">/Informasi Tugas</small></h4>
    <hr>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="text-heading">DAFTAR TUGAS</h4>
                    <hr>

                    <div class="row">
                        <?php
                        // cek tabel tugas
                        $kelas = mysqli_query($con, "SELECT * FROM kelas_tugas WHERE id_kelas='$_SESSION[kelas]' AND id_jurusan='$_SESSION[jurusan]' ORDER BY id_tugas DESC");
                        foreach ($kelas as $d) {
                            if ($d['aktif'] == 'N') {
                                echo '<div class="col-12">
                                        <div class="alert alert-danger text-center">
                                            <b>Tidak ada Tugas Untuk Kelas Kamu!</b>
                                        </div>
                                      </div>';
                            } else {
                                $ujian = mysqli_query($con, "SELECT *, DATE_ADD(tanggal, INTERVAL waktu DAY) AS jatuh_tempo,
                                DATEDIFF(DATE_ADD(tanggal, INTERVAL waktu DAY), CURDATE()) AS selisih FROM tb_tugas
                                INNER JOIN tb_jenistugas ON tb_tugas.id_jenistugas=tb_jenistugas.id_jenistugas
                                INNER JOIN tb_guru ON tb_tugas.id_guru=tb_guru.id_guru
                                INNER JOIN tb_master_mapel ON tb_tugas.id_mapel=tb_master_mapel.id_mapel
                                INNER JOIN tb_master_semester ON tb_tugas.id_semester=tb_master_semester.id_semester
                                WHERE tb_tugas.id_tugas='$d[id_tugas]' ORDER BY tb_tugas.id_tugas DESC");

                                foreach ($ujian as $t) { ?>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="alert alert-dark">
                                            <h5 class="mb-2">TUGAS <strong><?= $t['mapel'] ?></strong></h5>
                                            <p>Oleh: <b><?= $t['nama_guru'] ?></b></p>
                                            <p>Judul: <b><?= $t['judul_tugas'] ?></b></p>

                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <tr>
                                                        <th>Jenis Tugas</th>
                                                        <td>:</td>
                                                        <td><?= $t['jenis_tugas'] ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Batas Pengumpulan</th>
                                                        <td>:</td>
                                                        <td><?= date('d-F-Y', strtotime($t['jatuh_tempo'])) ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Sisa Waktu</th>
                                                        <td>:</td>
                                                        <td><?= $t['selisih'] ?> Hari Lagi</td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <hr>
                                            <?php
                                            $tgls = date("Y-m-d");
                                            if ($t['selisih'] <= 0) { ?>
                                                <div class="alert alert-danger">Waktu Habis! Anda tidak dapat mengerjakan tugas ini.</div>
                                            <?php } elseif ($tgls < $t['tanggal']) { ?>
                                                <div class="alert alert-warning">Tugas belum aktif! Akan aktif pada <b><?= date('d-F-Y', strtotime($t['tanggal'])) ?></b></div>
                                                <?php } else {
                                                $cektugas = mysqli_query($con, "SELECT * FROM tugas_siswa WHERE id_tugas='$d[id_tugas]' AND id_siswa='$_SESSION[Siswa]'");
                                                $jml = mysqli_num_rows($cektugas);
                                                if ($jml < 1) {
                                                    echo "<span class='badge badge-danger'>Belum dikerjakan</span>";
                                                ?>
                                                    <p></p>
                                                    <a href="?page=tugas&act=upload&tugas=<?= $t['id_tugas'] ?>&id=<?= $t['id_jenistugas'] ?>&jenis=<?= $t['jenis_tugas'] ?>" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i> Kerjakan</a>
                                                    <a href="../Report/tugas/download_tugas.php?tugas=<?= $t['id_tugas'] ?>&kelas=<?= $_SESSION['kelas'] ?>&jurusan=<?= $_SESSION['jurusan'] ?>" class="btn btn-success btn-sm" target="_blank"><i class="fa fa-download"></i> Download</a>
                                            <?php
                                                } else {
                                                    echo "<span class='badge badge-success'>Sudah dikerjakan</span>";
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                        <?php }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>