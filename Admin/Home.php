<?php
session_start();
include '../config/db.php';

if (@$_SESSION['Admin']) {
?>
<?php
  if (@$_SESSION['Admin']) {
    $sesi = @$_SESSION['Admin'];
  }
  $sql = mysqli_query($con, "SELECT * FROM tb_admin WHERE id_admin = '$sesi'") or die(mysqli_error($con));
  $data = mysqli_fetch_array($sql);
}


?>
<div class="content-wrapper">
  <h3> <b>Dashboard</b> <small class="text-muted">/Admin</small>
  </h3>
  <hr>
  <div class="row">

    <div class="col-md-9">
      <div class="card">
        <div class="card-body">
          <center>
            <h2>
              Selamat <strong>Datang, </strong>
              <?= $data['username']; ?>
            </h2>
          </center>

        </div>
      </div>
    </div>

    <div class="col-md-3" style="overflow:scroll;height:600px;border-radius:7px;background-color:white">
      <p class="mt-3 ml-3"><h4><i class="fa fa-user text-success"></i> <b class="text-success">User</b> Konfirmasi</h4><hr></p><div class="mt-3">
       

        <!-- info daftar siswa -->
        <?php
        $sqls = mysqli_query($con, "SELECT * FROM tb_siswa

          INNER JOIN tb_master_kelas ON tb_siswa.id_kelas=tb_master_kelas.id_kelas
          INNER JOIN tb_master_jurusan ON tb_siswa.id_jurusan=tb_master_jurusan.id_jurusan

         WHERE tb_siswa.aktif='N' ORDER BY tb_siswa.id_siswa DESC");
        foreach ($sqls as $d) { ?>
          <?php
          if ($d['confirm'] == 'Yes') {
            # code...
          } else {
          ?>
            <div class="alert alert-success alert-dismissible" role="alert">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              <strong><?= $d['nama_siswa'] ?>!</strong> Membuat Akun <em><a href="" data-toggle="modal" data-target="#siswa<?= $d['id_siswa'] ?>"> Konfirmasi</a></em>
            </div>

            <!-- modal akun siswa -->
            <div class="modal fade" id="siswa<?= $d['id_siswa'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title"> Informasi Pendaftar </h4>
                  </div>
                  <center>
                    <h4>SISWA</h4>
                  </center>
                  <table class="table">
                    <tr>
                      <td colspan="3" align="center">
                        <img src="../vendor/images/imgdata_Siswa_diadmin/userdata.png" class="img-thumbnail" style="width:60px;height:60px;">
                      </td>
                    </tr>
                    <tr>
                      <td>Nis</td>
                      <td>:</td>
                      <td><?= $d['nis']; ?></td>
                    </tr>
                    <tr>
                      <td>Nama Siswa</td>
                      <td>:</td>
                      <td><?= $d['nama_siswa']; ?></td>
                    </tr>
                    <tr>
                      <td>Kelas/Jurusan</td>
                      <td>:</td>
                      <td><?= $d['kelas']; ?>/<?= $d['jurusan']; ?></td>
                    </tr>
                  </table>

                  <div class="modal-footer">
                    <a href="?page=siswa&act=unconfirm&id=<?= $d['id_siswa']; ?>" class="btn btn-danger">Tolak</a>
                    <a href="?page=siswa&act=confirm&id=<?= $d['id_siswa']; ?>" class="btn btn-success"> Setujui</a>
                  </div>

                </div>
              </div>
            </div>

          <?php
          }

          ?>


        <?php } ?>


      </div>
    </div>



  </div>
</div>