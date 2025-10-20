		<?php

		// Proses pengiriman pesan baru
		if (isset($_GET['page']) && $_GET['page'] == 'proses' && isset($_GET['act']) && $_GET['act'] == 'send' && $_SERVER['REQUEST_METHOD'] == 'POST') {
			// Validasi sesi
			if (!isset($_SESSION['Guru']) && !isset($_SESSION['Siswa'])) {
				$_SESSION['error_message'] = "Anda harus login untuk mengakses forum!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Anda harus login untuk mengakses forum!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('login.php');
			} ,3000);   
		</script>";
				exit;
			}

			// Tentukan id_pengirim dan tipe_pengirim
			if (isset($_SESSION['Guru'])) {
				$id_pengirim = $_SESSION['Guru'];
				$tipe_pengirim = 'guru';
			} elseif (isset($_SESSION['Siswa'])) {
				$id_pengirim = $_SESSION['id_siswa'];
				$tipe_pengirim = 'siswa';
			}

			$id_materi = isset($_GET['id_materi']) ? (int)$_GET['id_materi'] : 0;

			// Validasi input
			$errors = [];
			if (empty($_POST['isi_pesan'])) {
				$errors[] = "Isi pesan tidak boleh kosong";
			}
			if (empty($id_pengirim)) {
				$errors[] = "ID pengirim tidak valid";
			}
			if (empty($tipe_pengirim)) {
				$errors[] = "Tipe pengirim tidak valid";
			}
			if ($id_materi <= 0) {
				$errors[] = "ID materi tidak valid";
			}
			if (empty($_POST['id_kelas']) || !is_numeric($_POST['id_kelas'])) {
				$errors[] = "ID kelas tidak valid";
			}
			if (empty($_POST['id_jurusan']) || !is_numeric($_POST['id_jurusan'])) {
				$errors[] = "ID jurusan tidak valid";
			}

			// Buat URL redirect
			$redirect_url = "index.php?page=materi&act=fordisk&id_materi=$id_materi";
			if (isset($_GET['ID'])) {
				$redirect_url .= "&ID=" . htmlspecialchars($_GET['ID']);
			}
			if (isset($_GET['jurusan'])) {
				$redirect_url .= "&jurusan=" . urlencode($_GET['jurusan']);
			}

			if (!empty($errors)) {
				$_SESSION['error_message'] = implode("<br>", $errors);
				$error_message = implode("\\n", $errors); // Untuk JavaScript
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  '$error_message',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi materi
			$stmt = $con->prepare("SELECT * FROM tb_materi WHERE id_materi = ?");
			if (!$stmt) {
				$_SESSION['error_message'] = "Error preparing statement: " . $con->error;
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Error preparing statement: " . addslashes($con->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}
			$stmt->bind_param("i", $id_materi);
			$stmt->execute();
			$materi = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$materi) {
				$_SESSION['error_message'] = "Materi tidak ditemukan!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Materi tidak ditemukan!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi id_kelas di tb_master_kelas
			$id_kelas = (int)$_POST['id_kelas'];
			$stmt = $con->prepare("SELECT id_kelas FROM tb_master_kelas WHERE id_kelas = ?");
			$stmt->bind_param("i", $id_kelas);
			$stmt->execute();
			$kelas_exists = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$kelas_exists) {
				$_SESSION['error_message'] = "ID kelas ($id_kelas) tidak ditemukan di tb_master_kelas!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'ID kelas ($id_kelas) tidak ditemukan di tb_master_kelas!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi id_jurusan di tb_master_jurusan
			$id_jurusan = (int)$_POST['id_jurusan'];
			$stmt = $con->prepare("SELECT id_jurusan FROM tb_master_jurusan WHERE id_jurusan = ?");
			$stmt->bind_param("i", $id_jurusan);
			$stmt->execute();
			$jurusan_exists = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$jurusan_exists) {
				$_SESSION['error_message'] = "ID jurusan ($id_jurusan) tidak ditemukan di tb_master_jurusan!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'ID jurusan ($id_jurusan) tidak ditemukan di tb_master_jurusan!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Proses penyimpanan pesan
			$isi_pesan = trim($_POST['isi_pesan']);
			$tanggal = date('Y-m-d H:i:s');

			$stmt = $con->prepare("INSERT INTO fordisk_chat (id_materi, id_pengirim, tipe_pengirim, id_kelas, id_jurusan, isi_pesan, tanggal, status_baca) VALUES (?, ?, ?, ?, ?, ?, ?, 'belum_dibaca')");
			if (!$stmt) {
				$_SESSION['error_message'] = "Error preparing statement: " . $con->error;
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Error preparing statement: " . addslashes($con->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			$stmt->bind_param("issiiss", $id_materi, $id_pengirim, $tipe_pengirim, $id_kelas, $id_jurusan, $isi_pesan, $tanggal);
			if ($stmt->execute()) {
				$stmt->close();
				$_SESSION['success_message'] = "Pesan berhasil dikirim!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Sukses',
			text:  'Pesan Terkirim!',
			type: 'success',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			} else {
				$_SESSION['error_message'] = "Gagal menyimpan pesan: " . $stmt->error;
				$stmt->close();
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Gagal menyimpan pesan: " . addslashes($stmt->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}
		}

		// Proses pengiriman balasan
		if (isset($_GET['page']) && $_GET['page'] == 'proses' && isset($_GET['act']) && $_GET['act'] == 'send_reply' && $_SERVER['REQUEST_METHOD'] == 'POST') {
			// Validasi sesi
			if (!isset($_SESSION['Guru']) && !isset($_SESSION['Siswa'])) {
				$_SESSION['error_message'] = "Anda harus login untuk mengakses forum!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Anda harus login untuk mengakses forum!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('login.php');
			} ,3000);   
		</script>";
				exit;
			}

			// Tentukan id_pengirim dan tipe_pengirim
			if (isset($_SESSION['Guru'])) {
				$id_pengirim = $_SESSION['Guru'];
				$tipe_pengirim = 'guru';
			} elseif (isset($_SESSION['Siswa'])) {
				$id_pengirim = $_SESSION['id_siswa'];
				$tipe_pengirim = 'siswa';
			}

			$id_materi = isset($_GET['id_materi']) ? (int)$_GET['id_materi'] : 0;

			// Validasi input
			$errors = [];
			if (empty($_POST['isi_pesan'])) {
				$errors[] = "Isi pesan balasan tidak boleh kosong";
			}
			if (empty($_POST['balasan_dari']) || !is_numeric($_POST['balasan_dari'])) {
				$errors[] = "ID pesan yang dibalas tidak valid";
			}
			if (empty($id_pengirim)) {
				$errors[] = "ID pengirim tidak valid";
			}
			if ($id_materi <= 0) {
				$errors[] = "ID materi tidak valid";
			}
			if (empty($_POST['id_kelas']) || !is_numeric($_POST['id_kelas'])) {
				$errors[] = "ID kelas tidak valid";
			}
			if (empty($_POST['id_jurusan']) || !is_numeric($_POST['id_jurusan'])) {
				$errors[] = "ID jurusan tidak valid";
			}

			// Buat URL redirect
			$redirect_url = "index.php?page=materi&act=fordisk&id_materi=$id_materi";
			if (isset($_GET['ID'])) {
				$redirect_url .= "&ID=" . htmlspecialchars($_GET['ID']);
			}
			if (isset($_GET['jurusan'])) {
				$redirect_url .= "&jurusan=" . urlencode($_GET['jurusan']);
			}

			if (!empty($errors)) {
				$_SESSION['error_message'] = implode("<br>", $errors);
				$error_message = implode("\\n", $errors); // Untuk JavaScript
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  '$error_message',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi materi
			$stmt = $con->prepare("SELECT * FROM tb_materi WHERE id_materi = ?");
			if (!$stmt) {
				$_SESSION['error_message'] = "Error preparing statement: " . $con->error;
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Error preparing statement: " . addslashes($con->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}
			$stmt->bind_param("i", $id_materi);
			$stmt->execute();
			$materi = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$materi) {
				$_SESSION['error_message'] = "Materi tidak ditemukan!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Materi tidak ditemukan!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi id_kelas di tb_master_kelas
			$id_kelas = (int)$_POST['id_kelas'];
			$stmt = $con->prepare("SELECT id_kelas FROM tb_master_kelas WHERE id_kelas = ?");
			$stmt->bind_param("i", $id_kelas);
			$stmt->execute();
			$kelas_exists = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$kelas_exists) {
				$_SESSION['error_message'] = "ID kelas ($id_kelas) tidak ditemukan di tb_master_kelas!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'ID kelas ($id_kelas) tidak ditemukan di tb_master_kelas!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi id_jurusan di tb_master_jurusan
			$id_jurusan = (int)$_POST['id_jurusan'];
			$stmt = $con->prepare("SELECT id_jurusan FROM tb_master_jurusan WHERE id_jurusan = ?");
			$stmt->bind_param("i", $id_jurusan);
			$stmt->execute();
			$jurusan_exists = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$jurusan_exists) {
				$_SESSION['error_message'] = "ID jurusan ($id_jurusan) tidak ditemukan di tb_master_jurusan!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'ID jurusan ($id_jurusan) tidak ditemukan di tb_master_jurusan!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Validasi balasan_dari
			$balasan_dari = (int)$_POST['balasan_dari'];
			$stmt = $con->prepare("SELECT id_chat FROM fordisk_chat WHERE id_chat = ? AND id_materi = ?");
			$stmt->bind_param("ii", $balasan_dari, $id_materi);
			$stmt->execute();
			$chat_exists = $stmt->get_result()->fetch_assoc();
			$stmt->close();

			if (!$chat_exists) {
				$_SESSION['error_message'] = "Pesan yang dibalas (id_chat: $balasan_dari) tidak ditemukan!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Pesan yang dibalas (id_chat: $balasan_dari) tidak ditemukan!',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			// Proses penyimpanan balasan
			$isi_pesan = trim($_POST['isi_pesan']);
			$tanggal = date('Y-m-d H:i:s');

			$stmt = $con->prepare("INSERT INTO fordisk_chat (id_materi, id_pengirim, tipe_pengirim, id_kelas, id_jurusan, isi_pesan, tanggal, balasan_dari, status_baca) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'belum_dibaca')");
			if (!$stmt) {
				$_SESSION['error_message'] = "Error preparing statement: " . $con->error;
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Error preparing statement: " . addslashes($con->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}

			$stmt->bind_param("issiissi", $id_materi, $id_pengirim, $tipe_pengirim, $id_kelas, $id_jurusan, $isi_pesan, $tanggal, $balasan_dari);
			if ($stmt->execute()) {
				$stmt->close();

				// Update status baca pesan asli
				$stmt = $con->prepare("UPDATE fordisk_chat SET status_baca = 'sudah_dibaca' WHERE id_chat = ?");
				if ($stmt) {
					$stmt->bind_param("i", $balasan_dari);
					$stmt->execute();
					$stmt->close();
				}

				$_SESSION['success_message'] = "Balasan berhasil dikirim!";
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Sukses',
			text:  'Berhasil Mengirim Balasan!',
			type: 'success',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			} else {
				$_SESSION['error_message'] = "Gagal menyimpan balasan: " . $stmt->error;
				$stmt->close();
				echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Gagal menyimpan balasan: " . addslashes($stmt->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('$redirect_url');
			} ,3000);   
		</script>";
				exit;
			}
		}


		if (isset($_POST['porifilUpdate'])) {
			$password = sha1($_POST['password']);

			$gambar = time() . "-" . @$_FILES['foto']['name'];
			if (!empty($_FILES['foto']['name'])) {
				$select = mysqli_query($con, "select foto from tb_siswa where id_siswa='$_POST[ID]'");
				$imagee = mysqli_fetch_array($select);
				unlink('../vendor/images/img_Siswa/' . $imagee['foto']);
				move_uploaded_file($_FILES['foto']['tmp_name'], "../vendor/images/img_Siswa/$gambar");
				$sql = mysqli_query($con, "UPDATE tb_siswa SET nama_siswa='$_POST[nama]',password='$password',foto='$gambar',id_kelas='$_POST[kelas]',id_jurusan='$_POST[jurusan]' WHERE id_siswa='$_POST[ID]' ") or die(mysqli_error($con));
				if ($sql) {
					echo "
					<script type='text/javascript'>
					setTimeout(function () {
					swal({
					title: 'Sukses',
					text:  'Data Telah Diubah !',
					type: 'success',
					timer: 3000,
					showConfirmButton: true
					});     
					},10);  
					window.setTimeout(function(){ 
					window.location.replace('?page=profil');
					} ,3000);   
				</script>";
				}
			} else {

				$sql = mysqli_query($con, "UPDATE tb_siswa SET nama_siswa='$_POST[nama]',password='$password',id_kelas='$_POST[kelas]',id_jurusan='$_POST[jurusan]' WHERE id_siswa='$_POST[ID]' ") or die(mysqli_error($con));
				if ($sql) {
					echo "
					<script type='text/javascript'>
					setTimeout(function () {
					swal({
					title: 'Sukses',
					text:  'Data Telah Diubah !',
					type: 'success',
					timer: 3000,
					showConfirmButton: true
					});     
					},10);  
					window.setTimeout(function(){ 
					window.location.replace('?page=profil');
					} ,3000);   
				</script>";
				}
			}
		} elseif (isset($_POST['individuUpload'])) {
			$allowed_ext  = array('doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'rar', 'zip', 'png', 'jpg', 'mp4', 'avi');
			$file_name    = $_FILES['file']['name'];
			@$file_ext     = strtolower(end(explode('.', $file_name)));
			$file_size    = $_FILES['file']['size'];
			$file_tmp     = $_FILES['file']['tmp_name'];
			$subjek = $_POST['subjek'];
			$nama     = time();
			$date = date('Y-m-d');
			if (in_array($file_ext, $allowed_ext) === true) {
				if ($file_size < 30440700) {
					$lokasi = '../vendor/file/tugas' . 'TUGAS-INDIVIDU_' . $nama . '.' . $file_ext;
					move_uploaded_file($file_tmp, $lokasi);
					$in = mysqli_query($con, "INSERT INTO tugas_siswa VALUES ('NULL','$_POST[id_tugas]','$subjek',$_POST[id_siswa],'','$nama','$file_ext','$file_size','$lokasi','$date','$_POST[ket]')");

					if ($in) {

						echo "
					<script type='text/javascript'>
					setTimeout(function () {
					swal({
					title: 'Sukses',
					text:  'Data Tersimpan !',
					type: 'success',
					timer: 3000,
					showConfirmButton: true
					});     
					},10);  
					window.setTimeout(function(){ 
					window.location.replace('?page=tugas');
					} ,3000);   
				</script>";
					} else {
						echo '<div class="error">ERROR: Gagal upload file!</div>';
					}
				} else {
					echo '<div class="error">ERROR: Besar ukuran file (file size) maksimal 2 Mb!</div>';
				}
			} else {

				echo '<div class="error">ERROR: Tipe file tidak di izinkan!</div>';
			}
		} elseif (isset($_POST['kelompokUpload'])) {
			$allowed_ext  = array('doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'rar', 'zip', 'png', 'jpg', 'mp4', 'avi');
			$file_name    = $_FILES['file']['name'];
			@$file_ext     = strtolower(end(explode('.', $file_name)));
			$file_size    = $_FILES['file']['size'];
			$file_tmp     = $_FILES['file']['tmp_name'];
			$subjek = $_POST['subjek'];
			$nama     = time();
			$date = date('Y-m-d');
			if (in_array($file_ext, $allowed_ext) === true) {
				if ($file_size < 30440700) {
					$lokasi = '../vendor/file/tugas' . 'TUGAS-KELOMPOK_' . $nama . '.' . $file_ext;
					move_uploaded_file($file_tmp, $lokasi);
					$in = mysqli_query($con, "INSERT INTO tugas_siswa VALUES ('NULL','$_POST[id_tugas]','$subjek',$_POST[id_siswa],'$_POST[anggota]','$nama','$file_ext','$file_size','$lokasi','$date','$_POST[ket]')");

					if ($in) {

						echo "
					<script type='text/javascript'>
					setTimeout(function () {
					swal({
					title: 'Sukses',
					text:  'Data Tersimpan !',
					type: 'success',
					timer: 3000,
					showConfirmButton: true
					});     
					},10);  
					window.setTimeout(function(){ 
					window.location.replace('?page=tugas');
					} ,3000);   
				</script>";
					} else {
						echo '<div class="error">ERROR: Gagal upload file!</div>';
					}
				} else {
					echo '<div class="error">ERROR: Besar ukuran file (file size) maksimal 1 Mb!</div>';
				}
			} else {

				echo '<div class="error">ERROR: Ekstensi file tidak di izinkan!</div>';
			}
		}

		?>
		