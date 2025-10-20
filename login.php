<?php
session_start();
include 'config/db.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>E-Learning</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--===============================================================================================-->
  <link rel="shortcut icon" type="image/png" href="vendor/images/logo_url.png" />
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/bootstrap/css/bootstrap.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/fonts/iconic/css/material-design-iconic-font.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/animate/animate.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/css-hamburgers/hamburgers.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/animsition/css/animsition.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/select2/select2.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/vendor/daterangepicker/daterangepicker.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendor/login/css/util.css">
  <link rel="stylesheet" type="text/css" href="vendor/login/css/main.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" href="vendor/node_modules/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="vendor/node_modules/simple-line-icons/css/simple-line-icons.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="vendor/css/style.css">
  <!-- endinject -->
  <link href="vendor/sweetalert/sweetalert.css" rel="stylesheet" />
</head>

<body>

  <div class="limiter">
    <div class="container-login100" style="background-image: url('vendor/login/images/bg-02.png');">
      <div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
        <center><img src="vendor/images/logo_sirval.png" alt="" height="150" width="150"></center>
        <form method="post" action="" class="login100-form validate-form">
          <span class="login100-form-title p-b-49">

          </span>

          <div class="wrap-input100 validate-input m-b-23" data-validate="Username is reauired">
            <span for="nis" class="label-input100">Username</span>
            <input class="input100" type="text" name="username" placeholder="Type your username">
            <span class="focus-input100" data-symbol="&#xf206;"></span>
          </div>

          <div class="wrap-input100 validate-input m-b-23" data-validate="Password is required">
            <span for="Password" class="label-input100">Password</span>
            <input class="input100" type="password" name="password" placeholder="Type your password">
            <span class="focus-input100" data-symbol="&#xf190;"></span>
          </div>

          <div class="wrap-input100 validate-input" data-validate="Password is required">
            <span class="label-input100">User</span>
            <select name="level" class="form-control" required style="background-color: rgb(66, 73, 100);border-radius: 7px;color: #fff;font-weight: bold;">
              <option value="" disabled selected>-- Pilih Level --</option>
              <option value="1"> Guru </option>
              <option value="2"> Siswa </option>
              <option value="3"> Admin </option>
            </select>
          </div>

          <div class="text-right p-t-8 p-b-31">

          </div>

          <div class=" m-b-23" style="background-color:rgb(66, 73, 100); border-radius: 25px">
            <div class=""></div>
            <button value="LOGIN" name="Login" type="submit" class="login100-form-btn">
              Login
            </button>
          </div>

          <div class="" style="background-color:rgb(66, 73, 100); border-radius: 25px">
            <div class=""></div>
            <button value="daftar_elearning" type="submit" class="login100-form-btn" onclick="window.location.href='Home/Registrasion.php'">
              Daftar Akun Siswa?
            </button>
          </div>
        </form>
        <?php
        $script = ""; // Menampung script alert
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
          $email = $_POST['username'];
          $pass = sha1($_POST['password']);
          $level = $_POST['level'];

          // Periksa level login
          if ($level == '1') {
            $stmt = $con->prepare("SELECT * FROM tb_guru WHERE email = ? AND password = ? AND status = 'Y'");
            $stmt->bind_param("ss", $email, $pass);
          } elseif ($level == '2') {
            $stmt = $con->prepare("SELECT * FROM tb_siswa WHERE nis = ? AND password = ? AND aktif = 'Y'");
            $stmt->bind_param("ss", $email, $pass);
          } elseif ($level == '3') {
            $stmt = $con->prepare("SELECT * FROM tb_admin WHERE username = ? AND password = ? AND aktif = 'Y'");
            $stmt->bind_param("ss", $email, $pass);
          } else {
            echo "
        <script>
            alert('Level tidak valid');
            window.location.replace('?pages=login');
        </script>";
            exit();
          }

          $stmt->execute();
          $result = $stmt->get_result();
          $data = $result->fetch_array();
          $cek = $result->num_rows;

          if ($cek > 0) {
            $id = $data[0];

            if ($level == '1') {
              $_SESSION['Guru'] = $id;
              $_SESSION['upload_gambar'] = TRUE;
              $redirect = 'Guru/index.php';
            } elseif ($level == '2') {
              $_SESSION['Siswa'] = $id;
              $_SESSION['username'] = $data['nis'];
              $_SESSION['namalengkap'] = $data['nama_siswa'];
              $_SESSION['password'] = $data['password'];
              $_SESSION['nis'] = $data['nis'];
              $_SESSION['id_siswa'] = $data['id_siswa'];
              $_SESSION['kelas'] = $data['id_kelas'];
              $_SESSION['jurusan'] = $data['id_jurusan'];
              $_SESSION['tingkat'] = $data['tingkat'];

              // Update status menjadi online
              $updateStmt = $con->prepare("UPDATE tb_siswa SET status = 'Online' WHERE id_siswa = ?");
              $updateStmt->bind_param("i", $data['id_siswa']);
              $updateStmt->execute();
              $updateStmt->close();

              $redirect = 'Siswa/index.php';
            } elseif ($level == '3') {
              $_SESSION['Admin'] = $id;
              $_SESSION['upload_gambar'] = TRUE;
              $redirect = 'Admin/index.php';
            }

            $script = "
        <script type='text/javascript'>
            setTimeout(function () {
                swal({
                    title: 'Sukses',
                    text: 'Login Berhasil..',
                    type: 'success',
                    timer: 3000,
                    showConfirmButton: true
                });     
            }, 10);  
            window.setTimeout(function() { 
                window.location.replace('$redirect');
            }, 3000);   
        </script>";
          } else {
            $script = "
        <script type='text/javascript'>
            setTimeout(function () {
                swal({
                    title: 'Error',
                    text: 'User ID / Password Salah ',
                    type: 'error',
                    timer: 3000,
                    showConfirmButton: true
                });     
            }, 10);  
            window.setTimeout(function() { 
                window.location.replace('?pages=login');
            }, 3000);   
        </script>";
          }

          $stmt->close();
        }
        $con->close();
        ?>

      </div>
    </div>
  </div>


  <div id="dropDownSelect1"></div>

  <!--===============================================================================================-->
  <script src="vendor/login/vendor/jquery/jquery-3.2.1.min.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/vendor/animsition/js/animsition.min.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/vendor/bootstrap/js/popper.js"></script>
  <script src="vendor/login/vendor/bootstrap/js/bootstrap.min.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/vendor/select2/select2.min.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/vendor/daterangepicker/moment.min.js"></script>
  <script src="vendor/login/vendor/daterangepicker/daterangepicker.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/vendor/countdowntime/countdowntime.js"></script>
  <!--===============================================================================================-->
  <script src="vendor/login/js/main.js"></script>
  <script src="vendor/node_modules/jquery/dist/jquery.min.js"></script>
  <script src="vendor/node_modules/popper.js/dist/umd/popper.min.js"></script>
  <script src="vendor/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="vendor/sweetalert/sweetalert.min.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="../vendor/js/off-canvas.js"></script>
  <script src="../vendor/js/misc.js"></script>

  <?php
  if (!empty($script)) {
    echo $script;
  }
  ?>



</body>

</html>