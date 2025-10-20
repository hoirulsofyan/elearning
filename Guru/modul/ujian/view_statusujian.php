<div class="content-wrapper">
  <h4> <b>EVALUASI</b> <small class="text-muted">/ STATUS UJIAN SISWA</small>
  </h4>
  <hr>
  <?php
  // tampilakan data ujian 
  $ujian = mysqli_query($con, "SELECT * FROM ujian
INNER JOIN tb_master_mapel ON ujian.id_mapel=tb_master_mapel.id_mapel
INNER JOIN tb_jenisujian ON ujian.id_jenis=tb_jenisujian.id_jenis
INNER JOIN tb_master_semester ON ujian.id_semester=tb_master_semester.id_semester
WHERE ujian.id_guru='$data[id_guru]' AND ujian.id_ujian='$_GET[id]' ");
  $jm = mysqli_num_rows($ujian);
  foreach ($ujian as $d)

    // tampilkan kelas dan jurusan ujian
    $kelas = mysqli_query($con, "SELECT * FROM kelas_ujian
INNER JOIN tb_master_kelas ON kelas_ujian.id_kelas=tb_master_kelas.id_kelas
INNER JOIN tb_master_jurusan ON kelas_ujian.id_jurusan=tb_master_jurusan.id_jurusan
WHERE kelas_ujian.id_ujian='$_GET[id]' AND kelas_ujian.aktif='Y'  ");
  foreach ($kelas as $kls)
  ?>

  <div class="row purchace-popup">
    <div class="col-12">
      <div class="table-responsive"> <!-- Menjadikan tabel responsif -->
        <table class="table table-striped table-hover">
          <tr>
            <th colspan="5">DETAIL UJIAN <b><?= $d['jenis_ujian'] ?></b></th>
            <th>TANGGAL <b class="text-danger"><?= date('d-F-Y', strtotime($d['tanggal'])) ?></b></th>
          </tr>
          <tr>
            <th>Judul Ujian</th>
            <th>:</th>
            <td><?= $d['judul'] ?></td>
            <th>Semester</th>
            <th>:</th>
            <td><?= $d['semester'] ?></td>
          </tr>
          <tr>
            <th>Mata Pelajaran</th>
            <th>:</th>
            <td><?= $d['mapel'] ?></td>
            <th>Jumlah Soal</th>
            <th>:</th>
            <td><?= $d['jml_soal'] ?></td>
          </tr>
          <tr>
            <th>Kelas/Jurusan</th>
            <th>:</th>
            <td>
              <?php
              $nk = 1;
              foreach ($kelas as $kls) { ?>
                <span class="badge badge-info"><?= $nk++; ?>. <?= $kls['kelas'] ?> - <?= $kls['jurusan'] ?></span><br>
              <?php } ?>
            </td>
            <th>Waktu</th>
            <th>:</th>
            <td><?= $d['waktu'] ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>



  <?php
  // tampilkan tiap kelas ujian
  foreach ($kelas as $klsuj) { ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-body" style="overflow:scroll;height:600px;">
            <!-- <?= $klsuj['kelas'] ?> -<?= $klsuj['jurusan'] ?> -->

            <h4>DAFTAR SISWA <b><?= $klsuj['kelas'] ?> -<?= $klsuj['jurusan'] ?> </b> MENGIKUTI UJIAN</h4>
            <div class="table-responsive">
              <table class="table table-hover table-striped">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Foto Siswa</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  $sw = mysqli_query($con, "SELECT * FROM tb_siswa
                        INNER JOIN tb_master_kelas ON tb_siswa.id_kelas=tb_master_kelas.id_kelas
                        INNER JOIN tb_master_jurusan ON tb_siswa.id_jurusan=tb_master_jurusan.id_jurusan
                       WHERE tb_siswa.id_kelas='$klsuj[id_kelas]' AND tb_siswa.id_jurusan='$klsuj[id_jurusan]' ");
                  foreach ($sw as $s) { ?>
                    <tr>
                      <td>
                        <!-- <a href="" class="btn btn-danger btn-xs"> <i class="fa fa-undo"></i> </a> -->
                        <?php echo $no++; ?>.
                      </td>
                      <td>

                        <img src="<?= isset($s['foto']) && !empty($s['foto']) && file_exists('../vendor/images/img_Siswa/' . $s['foto'])
                                    ? '../vendor/images/img_Siswa/' . htmlspecialchars($s['foto'], ENT_QUOTES, 'UTF-8')
                                    : '../vendor/images/imgdata_Siswa/usersiswa.png'; ?>"
                          alt="image" style="border-radius: 100%; width: 30px; height: 30px;" />




                      </td>
                      <td><?= $s['nama_siswa']; ?></td>
                      <td><?= $s['kelas']; ?>-<?= $s['jurusan']; ?></td>
                      <td>
                        <?php
                        if ($s['status'] == 'off') {
                        ?>
                          <label class="badge badge-danger"> <?= $s['status']; ?></label>
                        <?php
                        } elseif ($s['status'] == 'Online') {
                        ?>
                          <label class="badge badge-dark"> <?= $s['status']; ?></label>
                        <?php
                        } elseif ($s['status'] == 'selesai') {
                        ?>
                          <label class="badge badge-success"> <?= $s['status']; ?></label>
                        <?php
                        } else {
                        ?>
                          <label class="badge badge-info"> <?= $s['status']; ?></label>
                        <?php
                        }


                        ?>
                      </td>
                    </tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>
        </div>


      </div>
    </div>

  <?php } ?>