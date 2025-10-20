<?php
// Buat koneksi ke database
$con = mysqli_connect("localhost", "root", "", "elearning") or die(mysqli_connect_error());

// Jalankan query dan simpan hasilnya di variabel $query
$query = mysqli_query($con, "UPDATE tb_siswa SET aktif='Y', confirm='Yes' WHERE id_siswa='{$_GET['id']}'") or die(mysqli_error($con));

if ($query) {	
	echo "
	<script type='text/javascript'>
	setTimeout(function () {
	swal({
	title: 'CONFIRMASI SUKSES',
	text:  'Akun telah Aktif !',
	type: 'success',
	timer: 3000,
	showConfirmButton: true
	});     
	},10);  
	window.setTimeout(function(){ 
	window.location.replace('index.php');
	} ,3000);   
	</script>";
}

// Tutup koneksi database
mysqli_close($con);
?>
