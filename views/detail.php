<!-- 
	Ini adalah halaman untuk melihat detail data buku yang sudah di input
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 27/05/2023 
-->

<?php
require_once('ceksesi.php');
// require_once('list.php');
require_once('../config/koneksi.php');

if(!isset ($_SESSION['token'])){
    $_SESSION['token'] = base64_encode( openssl_random_pseudo_bytes(32));
}

// var_dump($_SESSION['token']);
// var_dump($_REQUEST['token_detail']);

//cek apakah sudah menerima code dari tombol detail atau belum
//jika belum maka akan ke halaman list
if (!empty($_GET["btndetail"]) && $_SESSION['token'] == $_GET['token_detail']) {
    // Token sesuai, lanjutkan ke halaman detail
	unset($_SESSION['token']);
	// die($_SESSION['token'] . ' = ' . $_GET['token_detail']);
    $code = $_GET["code"];
    // ... kode untuk halaman detail.php
}else{
	echo "<script>window.location='list.php'</script>";
}


//untuk mengambil data code
$code = $_GET['code'];

//menampilkan data sesuai kode buku
$buku = mysqli_query($connect, "SELECT * FROM t_buku WHERE buku_kode='$code'");
$data = mysqli_fetch_assoc($buku);

?>


<!DOCTYPE html>
<html>
<head>
	<title>Perpustakaan</title>
	<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
</head>
<body>

<!-- NAVIGASI -->
<nav class="navbar navbar-expand-sm bg-dark navbar-dark sticky-top">
	<ul class="navbar-nav">
		<li class="nav-item">
			<a class="nav-link" href="">Home</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="">Buku</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="">Kategori</a>
		</li>
	</ul>
</nav>
<!-- END NAVIGASI; -->

<div class="container" style="margin-top:30px;">

	<h3>Detail Data</h3>

	<div class="row justify-content-center">
		<div class="col-sm-4">

			<!-- menampilkan gambar buku, 
			jika tidak memiliki gambar maka akan di isi gambar default -->
			<img src="../assets/upload/
							<?php if($data["buku_gambar"] == ""):
								echo "default.jpg";
								else:
									echo $data["buku_gambar"];
								endif;
							?>" 
			class="rounded" style="width:80%;">

			<!-- menampilkan kode buku -->
			<h4 class="text-center text-info"><?= $data['buku_kode'] ?></h4>

			<div class="row justify-content-center" style="margin-top: 30px;">
				<a href="list.php" class="btn btn-success">kembali</a>			
			</div>
		</div>

		
		<div class="col-sm-8">

			<!-- menampilkan judul buku -->
			<h6 class="text-info">Judul</h6>
				<h3><?= $data['buku_judul'] ?></h3>

			<!-- menampilkan penerbit -->
			<h6 class="text-info">Penerbit</h6>
				<p><?= $data['buku_penerbit'] ?></p>

			<!-- menampilkan jenis buku -->
			<h6 class="text-info">Jenis Buku</h6>
				<p><?= $data['buku_jenis'] ?></p>

			<!-- menampilkan genre buku -->
			<h6 class="text-info">Genre Buku</h6>		
				<p><?= $data['buku_genre'] ?></p>

			<!-- menampilkan stok buku -->
			<h6 class="text-info">Stok</h6>
				<p><?= $data['buku_stok'] ?></p>

			<!-- menampilkan sinopsis -->
			<h6 class="text-info">Sinopsis</h6>
				<p><?= $data['buku_sinopsis'] ?></p>
		</div>
	</div>
</div>
</body>
</html>