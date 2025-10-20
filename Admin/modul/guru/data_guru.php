<div class="content-wrapper">
    <h4> <b>Manajemen</b> <small class="text-muted">/ Guru</small>
    </h4>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <p class="card-description">
                        <a href="?page=guru&act=add" class="btn text-white pull-right" style="background-color: rgba(33, 94, 226, 1);"><i class="fa fa-plus"></i> Add</a> <br>

                    </p>
                    <h4 class="card-title">Data Guru</h4>
                    <div class="table-responsive">
                        <table class="table table-condensed table-striped table-hover" id="data">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nip/Nuptk</th>
                                    <th>Nama Guru</th>
                                    <th>Email</th>
                                    <th>Foto</th>
                                    <th>Status</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $sql = mysqli_query($con, "SELECT * FROM tb_guru ORDER BY id_guru ASC");
                                foreach ($sql as $d) { ?>
                                    <tr>
                                        <td width="50"><b><?= $no++; ?>.</b> </td>
                                        <td><?= $d['nik'] ?> </td>
                                        <td><?= $d['nama_guru'] ?> </td>
                                        <td><?= $d['email'] ?> 
                                    
                                        </td>
                                        <?php
                                        $defaultFoto = "../vendor/images/imagedata_Guru/logo12.png";
                                        $fotoPath = "../vendor/images/img_Guru/" . (isset($d['foto']) ? $d['foto'] : '');

                                        // Jika foto kosong atau file tidak ditemukan, gunakan gambar default
                                        if (empty($d['foto']) || !is_file($fotoPath)) {
                                            $fotoPath = $defaultFoto;
                                        }

                                        // Tambahkan timestamp untuk mencegah caching browser
                                        $fotoPath .= "?t=" . time();
                                        ?>

                                        <td>
                                            <img src="<?= htmlspecialchars($fotoPath) ?>" class="img-thumbnail" style="width:50px;height:50px;">
                                        </td>

                                        <td><?php
                                            if ($d['status'] == 'Y') {
                                                echo "<a href=''><b class='badge badge-success'>Aktif</b></a>";
                                            } else {
                                                echo "<a href=''><b class='badge badge-danger'>Bloked</b></a>";
                                            }


                                            ?> </td>
                                        <td>
                                            <a href="?page=guru&act=edit&id=<?= $d['id_guru'] ?>" class="btn btn-xs text-white" style="background-color: rgba(33, 94, 226, 1);"><i class="fa fa-pencil"></i> Edit</a>

                                            <a href="?page=guru&act=del&id=<?= $d['id_guru']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');" class="btn btn-xs text-white" style="background-color: rgb(220, 53, 69);"><i class="fa fa-trash"></i> Del</a>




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