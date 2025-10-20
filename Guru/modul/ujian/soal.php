<div class="content-wrapper">
  <h4>
    <b>SOAL OBJEKTIF</b>
    <small class="text-muted">/ Data Soal</small>
  </h4>

  <div class="row purchace-popup">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2">
        <a href="?page=ujian&act=soaladd&ID=<?= $_GET['id']; ?>" class="btn btn-dark">
          <i class="fa fa-plus text-white"></i> Add Soal
        </a>
        <button type='button' class='btn btn-info' data-toggle='modal' data-target='#modal_upload'>
          <i class='fa fa-file-excel-o text-white'></i> Upload File Excel
        </button>
        <a href="../Report/soal/print_soal.php?ID=<?= $_GET['id']; ?>" target="_blank" class="btn btn-danger">
          <i class="fa fa-download text-white"></i> Download Soal
        </a>
      </div>
    </div>
  </div>

  <style>
    /* CSS Tambahan untuk memberikan jarak antar tombol */
    .d-flex.flex-wrap.gap-2 a,
    .d-flex.flex-wrap.gap-2 button {
      margin-right: 10px;
      /* Berikan jarak antar tombol */
    }

    .d-flex.flex-wrap.gap-3 a:last-child,
    .d-flex.flex-wrap.gap-3 button:last-child {
      margin-right: 0;
      /* Hilangkan margin untuk tombol terakhir */
    }

    /* Responsivitas */
    @media (max-width: 768px) {
      .d-flex.flex-wrap {
        flex-direction: column;
        align-items: center;
      }

      .d-flex.flex-wrap a,
      .d-flex.flex-wrap button {
        width: 100%;
        margin-bottom: 5px;
      }
    }
  </style>


  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Daftar Soal Objektif</h4>
          <div class="table-responsive">
            <table class='table table-striped'>
              <thead>
                <tr>
                  <th width="10">No</th>
                  <th>Soal</th>
                  <th>Pilihan Ganda</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $nomor = 1;
                $tampil = mysqli_query($con, "SELECT * FROM soal WHERE id_ujian='$_GET[id]' ORDER BY id_soal ASC");
                while ($r = mysqli_fetch_array($tampil)) { ?>
                  <tr>
                    <td><?= $nomor++; ?>.</td>
                    <td><b><?= $r['soal']; ?></b></td>
                    <td>
                      <ol type='A'>
                        <?php
                        for ($i = 1; $i <= 4; $i++) {
                          $kolom = "pilihan_$i";
                          if ($r['kunci'] == $i) {
                            echo "<li style='font-weight: bold'>$r[$kolom]</li>";
                          } else {
                            echo "<li>$r[$kolom]</li>";
                          }
                        }
                        ?>
                      </ol>
                    </td>
                    <td>
                      <a href="?page=ujian&act=soaledit&ids=<?= $r['id_soal']; ?>&ujian=<?= $_GET['id']; ?>" class='btn btn-dark btn-sm'>
                        <i class='fa fa-pencil'></i>
                      </a>
                      <a href="?page=ujian&act=soaldel&ids=<?= $r['id_soal']; ?>&id=<?= $_GET['id']; ?>"class='btn btn-dark btn-sm text-danger'
                        onclick="return confirm('Apakah Anda yakin ingin menghapus soal ini?');">
                        <i class='fa fa-trash'></i>
                      </a>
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
</div>

<!-- Modal Upload XLS -->
<div class='modal fade' id="modal_upload">
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h4 class='modal-title'>Upload EXCEL</h4>
      </div>
      <form action="?page=ujian&act=upSoal" enctype="multipart/form-data" method="post">
        <input type="hidden" name="ujian" value="<?= $_GET['id']; ?>">
        <div class='modal-body'>
          <div class='form-group'>
            <input type="file" id="file" name="excel" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <a href="../download/Template_Soal.xlsx" class="btn btn-success">
            <i class="fa fa-file-excel-o"></i> Contoh Excel
          </a>
          <button name="uploadSoal" type="submit" class="btn btn-primary">
            <i class="fa fa-upload"></i> Upload
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  /* CSS Tambahan untuk Responsivitas */
  @media (max-width: 768px) {
    .d-flex.flex-wrap {
      justify-content: center;
    }

    .btn {
      width: 100%;
      margin-bottom: 5px;
    }

    .table-responsive {
      overflow-x: auto;
    }
  }
</style>