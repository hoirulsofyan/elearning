<?php
include '../config/db.php';
//fungsi untuk mengkonversi size file
function formatBytes($bytes, $precision = 2)
{
	$units = array('B', 'KB', 'MB', 'GB', 'TB');

	$bytes = max($bytes, 0);
	$pow = floor(($bytes ? log($bytes) : 0) / log(1024));
	$pow = min($pow, count($units) - 1);

	$bytes /= pow(1024, $pow);

	return round($bytes, $precision) . ' ' . $units[$pow];
}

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

if (isset($_POST['mapelSave'])) {
	// Menggunakan isset() untuk memastikan data yang dikirimkan melalui POST ada
	$mapel = isset($_POST['mapel']) ? $_POST['mapel'] : '';
	$kelas = isset($_POST['kelas']) ? $_POST['kelas'] : '';
	$semester = isset($_POST['semester']) ? $_POST['semester'] : '';
	$jurusan = isset($_POST['jurusan']) ? $_POST['jurusan'] : '';

	// Validasi input
	if (empty($mapel) || empty($kelas) || empty($semester) || empty($jurusan)) {
		echo "
        <script>
            alert('Harap pilih semua data sebelum menyimpan!');
            window.history.back();
        </script>";
		exit;
	}

	// Pastikan kelas ada di tb_master_kelas
	$checkKelas = mysqli_query($con, "SELECT * FROM tb_master_kelas WHERE id_kelas = '$kelas'");
	if (mysqli_num_rows($checkKelas) == 0) {
		echo "
        <script>
            alert('Kelas tidak valid, silakan pilih kelas yang tersedia!');
            window.history.back();
        </script>";
		exit;
	}

	// Pastikan koneksi aman dan hindari SQL Injection
	$mapel = mysqli_real_escape_string($con, $mapel);
	$kelas = mysqli_real_escape_string($con, $kelas);
	$semester = mysqli_real_escape_string($con, $semester);
	$jurusan = mysqli_real_escape_string($con, $jurusan);

	// Jika validasi lolos, proses penyimpanan
	$sql = mysqli_query($con, "INSERT INTO tb_roleguru (id_guru, id_kelas, id_mapel, id_semester, id_jurusan) 
                               VALUES ('$_POST[id_guru]', '$kelas', '$mapel', '$semester', '$jurusan')")
		or die(mysqli_error($con));

	if ($sql) {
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
			window.location.replace('?page=mapel');
			} ,3000);   
		</script>";
	}
} elseif (isset($_POST['mapelUpdate'])) {

	$sql = mysqli_query($con, "UPDATE tb_roleguru SET id_kelas='$_POST[kelas]',id_mapel='$_POST[mapel]',id_semester='$_POST[semester]',id_jurusan='$_POST[jurusan]' WHERE id_roleguru='$_POST[ID]' ") or die(mysqli_error($con));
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
			window.location.replace('?page=mapel');
			} ,3000);   
		</script>";
	}
}
// end MAPEL

// Perangkat
elseif (isset($_POST['perangkatUpload'])) {


	$allowed_ext  = array('doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'rar', 'zip');

	$file_name    = $_FILES['file']['name'];
	@$file_ext     = strtolower(end(explode('.', $file_name)));
	$file_size    = $_FILES['file']['size'];
	$file_tmp     = $_FILES['file']['tmp_name'];

	$judul = $_POST['judul'];

	$nama     = time();
	$date = date('Y-m-d');



	if (in_array($file_ext, $allowed_ext) === true) {
		if ($file_size < 30440700) {
			$lokasi = '../vendor/file/' . 'PERANGKAT_' . $nama . '.' . $file_ext;
			move_uploaded_file($file_tmp, $lokasi);


			$in = mysqli_query($con, "INSERT INTO tb_perangkat VALUES(NULL,'$_POST[judul]','$nama','$file_ext', '$file_size', '$lokasi','$_POST[isi_perangkat]','$_POST[id_jenis]','$date','1','$_POST[id_roleguru]')");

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
			window.location.replace('?page=perangkat');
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
} elseif (isset($_POST['perangkatSave'])) {
	$nama = time();

	$date = date('Y-m-d');
	$sql = mysqli_query($con, "INSERT INTO tb_perangkat VALUES (NULL,'$_POST[judul]','$nama','text','File','--','$_POST[isi_perangkat]','$_POST[id_jenis]','$date','1','$_POST[id_roleguru]') ") or die(mysqli_error($con));
	if ($sql) {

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
			window.location.replace('?page=perangkat');
			} ,3000);   
		</script>";
	}
} elseif (isset($_POST['perangkatUpdate'])) {
	$date = date('Y-m-d');

	$sql = mysqli_query($con, "UPDATE tb_perangkat SET judul='$_POST[judul]', isi_perangkat='$_POST[isi_perangkat]',id_jenisperangkat='$_POST[id_jenis]',id_kelas='$_POST[id_kelas]',id_mapel='$_POST[id_mapel]',id_semester='$_POST[id_semester]',id_jurusan='$_POST[id_jurusan]' WHERE id_perangkat='$_POST[ID]' ") or die(mysqli_error($con));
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
			window.location.replace('?page=perangkat');
			} ,3000);   
		</script>";
	}
	// materi tambah
} elseif (isset($_POST['materiSave'])) {
	$date = date('Y-m-d');
	$nama = time();
	$id_kelas = (int)$_POST['id_kelas'];
	$id_jurusan = (int)$_POST['id_jurusan'];

	// Validasi id_kelas dan id_jurusan
	$stmt = $con->prepare("SELECT id_kelas FROM tb_master_kelas WHERE id_kelas = ?");
	$stmt->bind_param("i", $id_kelas);
	$stmt->execute();
	$kelas_exists = $stmt->get_result()->fetch_assoc();
	$stmt->close();

	if (!$kelas_exists) {
		echo "<script>alert('ID kelas tidak valid!'); window.history.back();</script>";
		exit;
	}

	$stmt = $con->prepare("SELECT id_jurusan FROM tb_master_jurusan WHERE id_jurusan = ?");
	$stmt->bind_param("i", $id_jurusan);
	$stmt->execute();
	$jurusan_exists = $stmt->get_result()->fetch_assoc();
	$stmt->close();

	if (!$jurusan_exists) {
		echo "<script>alert('ID jurusan tidak valid!'); window.history.back();</script>";
		exit;
	}

	$sql = mysqli_query($con, "INSERT INTO tb_materi VALUES (NULL,'$_POST[judul]','$_POST[materi]','$nama','text','0','--','$date','$_POST[id_roleguru]','Y','$id_kelas','$id_jurusan')") or die(mysqli_error($con));
	if ($sql) {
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
                window.location.replace('?page=materi');
            } ,3000);
            </script>";
	}
}
// materi upload file
// Perangkat
elseif (isset($_POST['materiFile'])) {


	$allowed_ext  = array('doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'rar', 'zip', 'png', 'jpg', 'mp4', 'avi');

	$file_name    = $_FILES['file']['name'];
	@$file_ext     = strtolower(end(explode('.', $file_name)));
	$file_size    = $_FILES['file']['size'];
	$file_tmp     = $_FILES['file']['tmp_name'];

	$judul = $_POST['judul'];

	$nama     = time();
	$date = date('Y-m-d');



	if (in_array($file_ext, $allowed_ext) === true) {
		if ($file_size < 304407000) {
			$lokasi = '../vendor/file/' . 'PERANGKAT_' . $nama . '.' . $file_ext;
			move_uploaded_file($file_tmp, $lokasi);


			$in = mysqli_query($con, "INSERT INTO tb_materi VALUES (NULL,'$_POST[judul]','$_POST[materi]','$nama','$file_ext','$file_size','$lokasi','$date','$_POST[id_roleguru]','Y')");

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
			window.location.replace('?page=materi');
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
} elseif (isset($_POST['materiUpdate'])) {

	$sql = mysqli_query($con, "UPDATE tb_materi SET judul_materi='$_POST[judul]',materi='$_POST[materi]',id_roleguru='$_POST[id_roleguru]' WHERE id_materi='$_POST[ID]' ") or die(mysqli_error($con));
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
			window.location.replace('?page=materi');
			} ,3000);   
		</script>";
	}
} elseif (isset($_POST['porifilUpdate'])) {
	$password = sha1($_POST['password']);

	$gambar = time() . "-" . @$_FILES['foto']['name'];
	if (!empty($_FILES['foto']['name'])) {
		$select = mysqli_query($con, "select foto from tb_guru where id_guru='$_POST[ID]'");
		$imagee = mysqli_fetch_array($select);
		unlink('../vendor/images/img_Guru/' . $imagee['foto']);
		move_uploaded_file($_FILES['foto']['tmp_name'], "../vendor/images/img_Guru/$gambar");
		$sql = mysqli_query($con, "UPDATE tb_guru SET nama_guru='$_POST[nama]',email='$_POST[email]',password='$password',foto='$gambar' WHERE id_guru='$_POST[ID]' ") or die(mysqli_error($con));
		if ($sql) {
			echo "
			<script type='text/javascript'>
			alert('Profil di perbarui');
			window.location.replace('?page=profil');
		</script>";
		}
	} else {
		$sqll = mysqli_query($con, "UPDATE tb_guru SET nama_guru='$_POST[nama]',email='$_POST[email]',password='$password' WHERE id_guru='$_POST[ID]' ") or die(mysqli_error($con));
		if ($sqll) {
			echo "
			<script type='text/javascript'>
			alert('Profil di perbarui');
			window.location.replace('?page=profil');
		</script>";
		}
	}
}


// simpan ujian
elseif (isset($_POST['ujianSave'])) {
	$sql = mysqli_query($con, "INSERT INTO ujian VALUES(NULL,'$_POST[judul]','$_POST[tgl]','$_POST[jam]:$_POST[menit]:00','$_POST[jumlah]','$_POST[acak]','0','$_POST[id_jenis]','$_POST[id_guru]','$_POST[id_mapel]','$_POST[id_semester]' ) ");
	if ($sql) {
		echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Sukses',
			text:  'Data Ditambahkan !',
			type: 'success',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('?page=ujian');
			} ,3000);   
		</script>";
	}
}
// Update ujian
elseif (isset($_POST['ujianEdit'])) {
	$sql = mysqli_query($con, "UPDATE ujian SET judul='$_POST[judul]',tanggal='$_POST[tgl]',waktu='$_POST[waktu]',jml_soal='$_POST[jumlah]',acak='$_POST[acak]',tipe='0',id_jenis='$_POST[id_jenis]',id_mapel='$_POST[id_mapel]',id_semester='$_POST[id_semester]' WHERE id_ujian='$_POST[id]' ");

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
			window.location.replace('?page=ujian');
			} ,3000);   
		</script>";
	}
}
// simapn kelas ujian
elseif (isset($_POST['kelasujianSave'])) {

	$kls = $_POST['kelas'];
	$jrs = $_POST['jurusan'];
	$jumlahTerpilih	= count($kls);
	for ($x = 0; $x < $jumlahTerpilih; $x++) {

		$s = mysqli_query($con, "INSERT INTO kelas_ujian(id_ujian,id_kelas,id_jurusan,aktif) 

		VALUES('$_POST[id]','$kls[$x]','$jrs[$x]','Y')") or die(mysqli_error($con));
		if ($s) {
			echo "
			<script>
			window.location='?page=ujian';
			</script>
			
			";
		}
	}
}
// simapn soal objektif
elseif (isset($_POST['objektifSave'])) {

	$sql = mysqli_query($con, "INSERT INTO soal(id_ujian, soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, kunci)
VALUES('$_POST[id]', '$_POST[soal]', '$_POST[p1]', '$_POST[p2]', '$_POST[p3]', '$_POST[p4]', '$_POST[kunci]')");

	if ($sql) {
		echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Sukses',
			text:  'Data Ditambahkan !',
			type: 'success',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('?page=ujian');
			} ,3000);   
		</script>";
	}
} elseif (isset($_POST['objektifEdit'])) {

	$sql = mysqli_query($con, "UPDATE soal SET soal='$_POST[soal]', pilihan_1='$_POST[p1]', pilihan_2='$_POST[p2]', pilihan_3='$_POST[p3]', pilihan_4='$_POST[p4]', kunci='$_POST[kunci]' WHERE id_soal='$_POST[ids]' ");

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
			window.location.replace('?page=ujian&act=soal&id=$_POST[id]');
			} ,3000);   
		</script>";
	}
}
// simpan tugas
elseif (isset($_POST['tugasSave'])) {
	// Validasi input data wajib
	// Validasi input data wajib
	$requiredFields = ['id_jenis', 'judul', 'isi_tugas', 'tgl', 'waktu', 'id_guru', 'id_mapel', 'id_semester'];
	$missingFields = [];

	foreach ($requiredFields as $field) {
		if (empty($_POST[$field]) || $_POST[$field] == '-- Pilih --') {
			$missingFields[] = $field;
		}
	}

	if (!empty($missingFields)) {
		// Jika ada field yang kosong
		echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Data Wajib Diisi',
            text: 'Harap lengkapi semua data yang diperlukan!',
        });
    </script>";
	} else {
		// Jika semua data terisi, lakukan penyimpanan
		$sql = mysqli_query($con, "INSERT INTO tb_tugas 
			VALUES (
				NULL,
				'$_POST[id_jenis]',
				'$_POST[judul]',
				'$_POST[isi_tugas]',
				'$_POST[tgl]',
				'$_POST[waktu]',
				'$_POST[jumlahanggota]',
				'$_POST[id_guru]',
				'$_POST[id_mapel]',
				'$_POST[id_semester]'
			)");

		if ($sql) {
			// Jika penyimpanan sukses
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
			window.location.replace('?page=tugas');
			} ,3000);   
		</script>";
		} else {
			// Jika terjadi error pada SQL
			echo "
			<script>
				Swal.fire({
					icon: 'error',
					title: 'Error',
					text: 'Terjadi kesalahan saat menyimpan data!',
				});
			</script>";
		}
	}
}

// edit tugas
elseif (isset($_POST['tugasEdit'])) {
	$sql = mysqli_query($con, "UPDATE tb_tugas SET id_jenistugas='$_POST[id_jenis]',judul_tugas='$_POST[judul]',isi_tugas='$_POST[isi_tugas]',tanggal='$_POST[tgl]',waktu='$_POST[waktu]',id_mapel='$_POST[id_mapel]',id_semester='$_POST[id_semester]' WHERE id_tugas='$_POST[ID]' ");
	if ($sql) {
		echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Sukses',
			text:  'Tugas Diubah!',
			type: 'success',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('?page=tugas');
			} ,3000);   
		</script>";
	}
}
// simapn kelas Tugas
elseif (isset($_POST['kelastugasSave'])) {

	$kls = $_POST['kelas'];
	$jrs = $_POST['jurusan'];
	$jumlahTerpilih	= count($kls);
	for ($x = 0; $x < $jumlahTerpilih; $x++) {

		$s = mysqli_query($con, "INSERT INTO kelas_tugas(id_tugas,id_kelas,id_jurusan,aktif) 

		VALUES('$_POST[id]','$kls[$x]','$jrs[$x]','Y')") or die(mysqli_error($con));
		if ($s) {
			echo "
			<script>
			window.location='?page=tugas';
			</script>
			
			";
		}
	}
}
