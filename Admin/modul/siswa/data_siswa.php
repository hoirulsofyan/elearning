<div class="content-wrapper">
    <h4> <b>Manajemen</b> <small class="text-muted">/ Siswa</small>
    </h4>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <p class="card-description">
                        <a href="?page=siswa&act=add" class="btn text-white pull-right" style="background-color: rgba(33, 94, 226, 1);"><i class="fa fa-plus"></i> Add</a><br>
                    </p>
                    <h4 class="card-title">Data Siswa</h4>
                    <div class="table-responsive">
                        <table class="table table-condensed table-striped table-hover" id="data">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nis</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Foto</th>
                                    <th>Status</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $sql = mysqli_query($con, "SELECT * FROM tb_siswa
                            INNER JOIN tb_master_kelas ON tb_siswa.id_kelas=tb_master_kelas.id_kelas
                            INNER JOIN tb_master_jurusan ON tb_siswa.id_jurusan=tb_master_jurusan.id_jurusan
                         ORDER BY id_siswa ASC");
                                foreach ($sql as $d) { ?>
                                    <tr>
                                        <td width="50"><b><?= $no++; ?>.</b> </td>
                                        <td><?= $d['nis'] ?> </td>
                                        <td><?= $d['nama_siswa'] ?> </td>
                                        <td><?= $d['kelas'] ?>-<?= $d['jurusan'] ?> 
                                    
                                    </td>
                                        <?php
                                        $defaultFoto = "../vendor/images/imgdata_Siswa_diadmin/userdata.png";

                                        // Cek apakah foto tersedia dan valid
                                        if (!empty($d['foto']) && is_file("../vendor/images/img_Siswa/" . $d['foto'])) {
                                            $fotoPath = "../vendor/images/img_Siswa/" . $d['foto'];
                                        } else {
                                            $fotoPath = $defaultFoto;
                                        }
                                        ?>

                                        <td>
                                            <img src="<?= htmlspecialchars($fotoPath, ENT_QUOTES, 'UTF-8') ?>" class="img-thumbnail" style="width:50px;height:50px;">
                                        </td>

                                        <td><?php
                                            if ($d['aktif'] == 'Y') {
                                                echo "<a href=''><b class='badge badge-success'>Aktif</b></a>";
                                            } else {
                                                echo "<a href=''><b class='badge badge-danger'>Bloked</b></a>";
                                            }


                                            ?> </td>
                                        <td>
                                            <a href="?page=siswa&act=edit&id=<?= $d['id_siswa'] ?>" class="btn btn-xs text-white" style="background-color: rgba(33, 94, 226, 1);"><i class="fa fa-pencil"></i> Edit</a>

                                            <a href="?page=siswa&act=del&id=<?= $d['id_siswa']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');" class="btn btn-xs text-white" style="background-color: rgb(220, 53, 69);"><i class="fa fa-trash"></i> Del</a>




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