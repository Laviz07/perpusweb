<!-- 
	Ini adalah halaman form untuk menambahkan data buku ke database
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 23/05/2023 
-->

<?php 
require_once('ceksesi.php');

if (!empty($_GET["btntambah"]) && $_SESSION['token'] == $_GET['token_tambah']) {
    // Token sesuai, lanjutkan ke halaman detail
	unset($_SESSION['token']);
	// die($_SESSION['token'] . ' = ' . $_GET['token_detail']);
    $code = $_GET["code"];
    // ... kode untuk halaman detail.php
}else{
	echo "<script>window.location='list.php'</script>";
}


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

	<h3>Tambah Data Buku</h3>

	<form class="form" method="POST" action="tambah_data.php" enctype="multipart/form-data">
		<div class="row">
			<div class="col-sm-4 pr-5">

				<!-- KODE BUKU -->
				<h6 class="mt-4">Kode Buku :</h6>
				<input type="text" class="form-control" required name="txtkode">

				<!-- JUDUL BUKU -->
				<h6 class="mt-4">Judul Buku :</h6>
				<input type="text" class="form-control" required name="txtjudul">

				<!-- PENERBIT BUKU -->
				<h6 class="mt-4">Penerbit Buku :</h6>
				<select class="form-control" required name="slpenerbit">
					<option>Pilih Penerbit</option>
					<option>Pastel Books (Mizan)</option>
					<option>Gramedia</option>
					<option>Erlangga</option>
					<option>Elex Media Komputindo</option>
				</select>

				<!-- STOK BUKU -->
				<h6 class="mt-4">Stok Buku :</h6>
				<input type="number" class="form-control" required name="numstok">

			</div>

			<div class="col-sm-4 pl-5">

				<!-- JENIS BUKU -->
				<h6 class="mt-4">Jenis Buku :</h6>
				<input type="radio" class="form-check-input"  name="rdjenis" id="religi" value="Religi">
				<label for="religi">Religi</label>

				<br><input type="radio" class="form-check-input"  name="rdjenis" id="pendidikan" value="Pendidikan">
				<label for="pendidikan">Pendidikan</label>

				<br><input type="radio" class="form-check-input"  name="rdjenis" id="novel" value="Novel">
				<label for="novel">Novel</label>

				<br><input type="radio" class="form-check-input"  name="rdjenis" id="komik" value="Komik">
				<label for="komik">Komik</label>

				<br><input type="radio" class="form-check-input"  name="rdjenis" id="cerpen" value="Cerpen">
				<label for="cerpen">Cerpen</label>

				<!-- GENRE BUKU -->
				<h6 class="mt-4">Genre Buku :</h6>
				
				<input type="checkbox" class="form-check-input"  name="cbgenre[]" id="ilmu" value="Ilmu Pengetahuan">
				<label for="ilmu">Ilmu Pengetahuan</label>
				
				<br><input type="checkbox" class="form-check-input"  name="cbgenre[]" id="romantis" value="Romantis">
				<label for="romantis">Romantis</label>

				<br><input type="checkbox" class="form-check-input"  name="cbgenre[]" id="komedi" value="Komedi">
				<label for="komedi">Komedi</label>

				<br><input type="checkbox" class="form-check-input"  name="cbgenre[]" id="horor" value="Horor">
				<label for="horor">Horor</label>

				<br><input type="checkbox" class="form-check-input"  name="cbgenre[]" id="aksi" value="Action">
				<label for="aksi">Action</label>
			</div>

			<div class="col-sm-4">

				<!-- GAMBAR BUKU -->
				<h6 class="mt-4">Gambar Buku :</h6>
				<input type="file" name="filegambar">

				<!-- SINOPSIS BUKU -->
				<h6 class="mt-4">Sinopsis Buku :</h6>
				<textarea class="form-control" required name="tasinopsis"></textarea>
					
			</div>

			<!-- SUBMIT -->
			<button type="submit" class="btn btn-primary mt-4" name="btnsimpan">Tambah Baru</button>

		</div>
	</form>
</div>

</body>
</html>