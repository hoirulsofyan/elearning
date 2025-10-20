<?php
session_start();
include '../config/db.php';

if (@$_SESSION['Siswa']) {
?>
    <?php
    if (@$_SESSION['Siswa']) {
        $sesi = @$_SESSION['Siswa'];
    }

    $sql = mysqli_query($con, "SELECT * FROM tb_siswa
 WHERE id_siswa = '$sesi'") or die(mysqli_error($con));
    $data = mysqli_fetch_array($sql);
    // data seklah.apl


    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>E-learning | <?= $data['nama_siswa']; ?></title>
        <!-- plugins:css -->

        <link rel="stylesheet" href="../vendor/node_modules/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="../vendor/node_modules/simple-line-icons/css/simple-line-icons.css">
        <!-- plugin css for this page -->
        <link rel="stylesheet" href="../vendor/node_modules/font-awesome/css/font-awesome.min.css" />
        <!-- endinject -->
        <!-- plugin css for this page -->
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <link rel="stylesheet" href="../vendor/css/style.css">
        <!-- endinject -->
        <link rel="shortcut icon" href="../vendor/images/logo_url.png" />
        <link href="../vendor/sweetalert/sweetalert.css" rel="stylesheet" />
        <script src="../vendor/js/jquery.min.js"></script>
        <script type="text/javascript" src="../assets/jquery/jquery-2.0.2.min.js"></script>
        <script type="text/javascript" src="../vendor/ckeditor/ckeditor.js"></script>
        <link rel="stylesheet" type="text/css" href="../vendor/css/jquery.dataTables.css">
        <script type="text/javascript" src="js/main.js"></script>
        <link href="css/ujian.css" rel="stylesheet">
        <script type="text/javascript" src="js/sidein_menu.js"></script>



        <script>
            function disableBackButton() {
                window.history.forward();
            }
            setTimeout("disableBackButton()", 0);
        </script>



    </head>

    <body>

        <div class="container-scroller">
            <!-- partial:../../partials/_navbar.html -->
            <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row" style="background: rgb(66, 73, 100)">
                <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center"
                    style="background-color: rgb(66, 73, 100)">
                    <div class="navbar-brand brand-logo" style="font-family:Aegyptus;font-weight: bold;font-size: 30px;">
                        <img src="../vendor/images/12.png" alt="logo" style="height: 45px;width: 45px;border-radius: 10px;">
                        <!-- <i class="fa fa-graduation-cap"></i> -->
                        <b style="color: rgb(255, 255, 255);">E-Learning</b>
                    </div>
                </div>
                <div class="navbar-menu-wrapper d-flex align-items-center">
                    <ul class="navbar-nav navbar-nav-left header-links d-none d-md-flex">

                        <li class="nav-item" style="width: 400px;">
                            <b style="color: rgb(255, 255, 255); text-decoration: none;">SMK Sirajul Falah Parung</b>
                        </li>


                    </ul>
                    <ul class="navbar-nav navbar-nav-right">
                        <?php
                        // notifikasi materi baru
                        $no = 1;
                        $sqlmtr = mysqli_query($con, "SELECT * FROM tb_materi

                        INNER JOIN tb_roleguru ON tb_materi.id_roleguru=tb_roleguru.id_roleguru
                        INNER JOIN tb_master_mapel ON tb_roleguru.id_mapel=tb_master_mapel.id_mapel
                        INNER JOIN tb_guru ON tb_roleguru.id_guru=tb_guru.id_guru
                        WHERE tb_roleguru.id_kelas='$data[id_kelas]' AND tb_roleguru.id_jurusan='$data[id_jurusan]' GROUP BY tb_roleguru.id_mapel ");
                        $jmlh = mysqli_num_rows($sqlmtr);

                        ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
                                data-toggle="dropdown">
                                <i class="mdi mdi-bell-ring"></i>
                                <span class="count"><?= $jmlh ?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                                aria-labelledby="notificationDropdown">
                                <a href="?page=materi" class="dropdown-item">
                                    <p class="mb-0 font-weight-normal float-left"><b><?= $jmlh; ?></b> Mata Pelajaran
                                    </p>
                                    <span class="badge badge-pill badge-warning float-right">Lihat Semua</span>
                                </a>
                                <?php
                                foreach ($sqlmtr as $row) { ?>
                                    <a href="?page=materi&act=mapel&ID=<?= $row['id_mapel']; ?>&mp=<?= $row['mapel']; ?>"
                                        class="dropdown-item preview-item">
                                        <div class="preview-thumbnail">
                                            <div class="preview-icon">

                                                <?php
                                                $defaultFoto = "../vendor/images/imagedata_Guru/logo12.png";
                                                $fotoPath = "../vendor/images/img_Guru/" . (isset($row['foto']) ? $row['foto'] : '');

                                                // Gunakan gambar default jika foto kosong atau file tidak ditemukan
                                                if (empty($row['foto']) || !is_file($fotoPath)) {
                                                    $fotoPath = $defaultFoto;
                                                }
                                                ?>
                                                <img src="<?= htmlspecialchars($fotoPath, ENT_QUOTES, 'UTF-8') ?>" alt="logo"
                                                    style="height:40px;width:40px;position: relative; top: -10px;">

                                            </div>
                                        </div>
                                        <div class="preview-item-content">
                                            <h6 class="preview-subject font-weight-medium"> <?= $row['mapel']; ?></h6>
                                            <p class="font-weight-light small-text">
                                                <?= $row['nama_guru']; ?>
                                            </p>
                                        </div>
                                    </a>

                                    <div class="dropdown-divider"></div>



                                <?php
                                }
                                ?>

                            </div>
                        </li>

                        <li class="nav-item d-none d-lg-block">
                            <a class="nav-link" href="?page=profil">

                                <?php
                                $fotoPath = "../vendor/images/img_Siswa/" . (isset($data['foto']) ? $data['foto'] : '');
                                $defaultFoto = "../vendor/images/imgdata_Siswa/usersiswa.png";

                                // Validasi apakah foto ada dan dapat diakses
                                if (empty($data['foto']) || !file_exists($fotoPath)) {
                                    $fotoPath = $defaultFoto;
                                }
                                ?>
                                <img id="profileImage" class="img-xs rounded-circle" src="<?= htmlspecialchars($fotoPath) ?>" alt="image">


                            </a>
                        </li>
                    </ul>
                    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                        data-toggle="offcanvas">
                        <span class="icon-menu"></span>
                    </button>
                </div>
            </nav>
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
                <!-- partial:../../partials/_sidebar.html -->
                <nav class="sidebar sidebar-offcanvas" id="sidebar">
                    <ul class="nav">
                        <li class="nav-item nav-profile">
                            <div class="nav-link">
                                <div class="profile-image">
                                    <a href="?page=profil">

                                        <?php
                                        $fotoPath = "../vendor/images/img_Siswa/" . $data['foto'];
                                        $defaultFoto = "../vendor/images/imgdata_Siswa/usersiswa.png";

                                        // Jika foto kosong atau file tidak ditemukan, gunakan gambar default
                                        if (empty($data['foto']) || !file_exists($fotoPath)) {
                                            $fotoPath = $defaultFoto;
                                        }
                                        ?>

                                        <img id="profileImage" src="<?= htmlspecialchars($fotoPath) ?>" alt="image">

                                    </a>
                                    <span class="online-status online"></span>
                                </div>
                                <div class="profile-name">
                                    <p class="name"><?= $data['nama_siswa']; ?></p>
                                    <p class="designation">Siswa</p>
                                    <div class="badge badge-teal mx-auto mt-3"><?= $data['status']; ?></div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php"><img class="menu-icon"
                                    src="../vendor/images/menu_icons/01.png" alt="menu icon"><span
                                    class="menu-title">DASHBOARD</span></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="collapse" href="#menuMateri" aria-expanded="false"
                                aria-controls="general-pages"> <img class="menu-icon"
                                    src="../vendor/images/menu_icons/04.png" alt="menu icon"> <span
                                    class="menu-title">MATERI</span><i class="menu-arrow"></i>
                            </a>
                            <div class="collapse" id="menuMateri">
                                <ul class="nav flex-column sub-menu">
                                    <?php
                                    $semester = mysqli_query($con, "SELECT * FROM tb_master_semester");
                                    foreach ($semester as $smt) { ?>
                                        <li class="nav-item">
                                            <a class="nav-link"
                                                href="?page=materi&act=semester&id=<?= $smt['id_semester']; ?>&semester=<?= $smt['semester']; ?>"><img
                                                    class="menu-icon" src="../vendor/images/menu_icons/04.png"
                                                    alt="menu icon"><?= $smt['semester']; ?> </a>
                                        </li>
                                    <?php } ?>




                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?page=tugas"><img class="menu-icon"
                                    src="../vendor/images/menu_icons/04.png" alt="menu icon"> <span class="menu-title">TUGAS
                                </span></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="collapse" href="#menuEvaluasi" aria-expanded="false"
                                aria-controls="general-pages"> <img class="menu-icon"
                                    src="../vendor/images/menu_icons/04.png" alt="menu icon"> <span
                                    class="menu-title">UJIAN DAN NILAI</span><i class="menu-arrow"></i>
                            </a>
                            <div class="collapse" id="menuEvaluasi">
                                <ul class="nav flex-column sub-menu">
                                    <li class="nav-item">
                                        <a class="nav-link" href="?page=ujian" style="font-size: 15px;"><i
                                                class="fa fa-info-circle"></i>&nbsp; INFO UJIAN</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="?page=evaluasi&act=nilai" style="font-size: 15px;"><i
                                                class="fa fa-file-text"></i>&nbsp; DAFTAR NILAI</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="?page=evaluasi" style="font-size: 15px;"><i
                                                class="fa fa-language"></i>&nbsp; DAFTAR SOAL</a>
                                    </li>


                                </ul>
                            </div>
                        </li>
                        <hr>

                        <li class="purchase-button p-1"
                            style="background-color:rgb(66, 73, 100); border-radius: 15px; text-align: center; font-size:18px; margin-right: 20px; margin-left: 20px;">
                            <a class="nav-link" style="color: #fff" href="logout.php?ID=<?php echo $data['id_siswa'] ?>">
                                Logout</a>
                        </li>

                    </ul>
                </nav>
                <!-- partial -->
                <div class="main-panel">

                    <!-- Konten -->
                    <?php
                    error_reporting();
                    $page = @$_GET['page'];
                    $act = @$_GET['act'];
                    if ($page == 'materi') {
                        if ($act == '') {
                            include 'modul/materi/data_materi.php';
                        } elseif ($act == 'fordisk') {
                            include 'modul/materi/forum.php';
                        } elseif ($act == 'mapel') {
                            include 'modul/materi/view_mapel.php';
                        } elseif ($act == 'semester') {
                            include 'modul/materi/view_semester.php';
                        }
                    } elseif ($page == 'profil') {
                        if ($act == '') {
                            include 'modul/profil/data_profil.php';
                        }
                    } elseif ($page == 'evaluasi') {
                        if ($act == '') {
                            include 'modul/evaluasi/data_soal.php';
                        } elseif ($act = 'nilai') {
                            include 'modul/evaluasi/data_nilai.php';
                        }
                    } elseif ($page == 'ujian') {
                        if ($act == '') {
                            include 'modul/evaluasi/info_ujian.php';
                        }
                    } elseif ($page == 'chat') {
                        if ($act == '') {
                            include 'chat.php';
                        } elseif ($act == 'del') {
                            include 'modul/chat/del.php';
                        }
                    } elseif ($page == 'tugas') {
                        if ($act == '') {
                            include 'modul/tugas/data_tugas.php';
                        } elseif ($act == 'upload') {
                            include 'modul/tugas/upload_tugas.php';
                        }
                    } elseif ($page == 'proses') {
                        include 'modul/models.php';
                        include '../media/story.html';
                    } elseif ($page == '') {
                        // include 'Home.php';
                    ?>
                        <div class="content-wrapper">
                            <h3> <b>Dashboard</b> <small class="text-muted">/Siswa</small>
                            </h3>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">

                                            <div id="isi"> </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php
                    } else {
                        echo "<b>4014!</b> Tidak ada halaman !";
                    }

                    ?>

                    <!-- End-kontent -->

                    <!-- content-wrapper ends -->
                    <!-- partial:../../partials/_footer.html -->
                    <footer class="footer">
                        <div class="container-fluid clearfix d-flex justify-content-end">
                            <span class="text-info d-block text-center text-sm-left d-sm-inline-block">Copyright @2025 e-learning. smk sirajul falah parung</span>
                        </div>
                    </footer>
                    <!-- partial -->
                </div>
                <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>

        <!-- container-scroller -->
        <!-- plugins:js -->

        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->

        <script src="../vendor/js/jquery.dataTables.js"></script>
        <script src="../vendor/node_modules/popper.js/dist/umd/popper.min.js"></script>
        <script src="../vendor/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <script src="../vendor/sweetalert/sweetalert.min.js"></script>
        <script src="script1.js"></script>
        <!-- endinject -->
        <!-- Plugin js for this page-->
        <!-- End plugin js for this page-->
        <!-- inject:js -->
        <script src="../vendor/js/off-canvas.js"></script>
        <script src="../vendor/js/misc.js"></script>
        <script src="../vendor/ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
        <!-- endinject -->
        <!-- Custom js for this page-->
        <!-- End custom js for this page-->


        <script>
            CKEDITOR.replace('ckeditor', {
                // uiColor:'#40c4ff'
                filebrowserImageBrowseUrl: '../vendor/kcfinder'
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#data').DataTable();
            });
        </script>


        <!-- <script src="js/jquery-scrolltofixed.js" type="text/javascript"></script>
        <script src="js/masonry.pkgd.min.js"></script>
        <script src="js/jquery.cookie.js"></script>
        <script src="js/common.js"></script>
        <script src="js/main.js"></script>
        <script src="js/cookieList.js"></script>
        <script src="js/backend.js"></script> -->




    </body>

    </html>


<?php
} else {

    include 'modul/500.html';

    // echo "<script>
    // window.location='../index.php';</script>";

}
