<!-- 
	Ini adalah halaman untuk melihat list buku
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 23/05/2023 
-->

<?php
require_once('ceksesi.php');

require_once('../config/koneksi.php');

$_SESSION['token'] = base64_encode( openssl_random_pseudo_bytes(32));

//untuk menampilkan data dari database
$sql = "SELECT buku_kode, buku_judul, buku_jenis, buku_penerbit, buku_gambar FROM t_buku";

$query = mysqli_query($connect, $sql);
?>


<!DOCTYPE html>
<html>
<head>
	<title>Perpustakaan</title>
	<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
</head>
<body>
<!-- BANNER -->
<div class="jumbotron"  style="margin-bottom:0">
	<h1>SELAMAT DATANG <?= $_SESSION["nama"] ?> </h1>
	<H6>DI PERPUSTAKAAN XI RPL A SMK NEGERI 1 KOTA BEKASI</H6>
</div>
<!-- END BANNER; -->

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
		<li class="nav-item">
			<a class="nav-link" href="logout.php">Logout</a>
		</li>
	</ul>
</nav>
<!-- END NAVIGASI; -->

<div class="container" style="margin-top:30px;">

	<h3>LIST Data Buku</h3>

	<div class="row">
		<div class="col-sm-10">
			<form class="form-inline" style="margin-bottom:10px;">
				<input type="text" name="" class="form-control">
				<button type="submit" class="btn btn-primary" style="margin-left:10px;">Submit</button>
			</form>
		</div>
		
		<div class="col-sm-2">
			<!-- <a href="form.php" class="btn btn-success float-right">tambah</a> -->
			<form method="GET" action="form.php">
				<input type="hidden" name="code" value="<?php echo $data['buku_kode']; ?>">
				<input type="hidden" name="token_tambah" value="<?php echo $_SESSION['token']; ?>">
				<button type="submit" class="btn btn-success float-right" name="btntambah" value="submit">Tambah</button>
			</form>
		</div>

	</div>

	<div class="row">
		<div class="col-sm-12">
			<table class="table table-striped table-bordered">
				<tr class="thead-light">
					<th>No</th>
					<th>Judul Buku</th>
					<th>Kategori</th>
					<th>Penerbit</th>
					<th>Gambar</th>
					<th>Aksi</th>
				</tr>
				
				<?php 

				$no = 1;
				
				//pengulangan untuk menampilkan data ke halaman sesuai banyak data yang ada di database
				while($data = mysqli_fetch_assoc($query)): 
				
				?>
				
				<tr>
					<!-- menampilkan nomer buku -->
					<td><?= $no++ ?></td>

					<!-- menampilkan judul buku -->
					<td><?= $data["buku_judul"] ?></td>

					<!-- menampilkan jenis buku -->
					<td><?= $data["buku_jenis"] ?></td>

					<!-- menampilkan penerbit buku -->
					<td><?= $data["buku_penerbit"] ?></td>

					<td>
						<!-- menampilkan gambar buku, 
						jika tidak memiliki gambar maka akan di isi gambar default -->
						<img src="../assets/upload/
							<?php if($data["buku_gambar"] == ""):
								echo "default.jpg";
								else:
									echo $data["buku_gambar"];
								endif;
							?>" 
							class="rounded" style="width:100px;"
						>
					</td>

					<td>
						<!-- button untuk ke halaman detail -->

						<!-- <button type="submit" class="btn btn-primary"  name="btndetail"
						onclick="location.href='detail.php?code=<?php echo $data['buku_kode']; ?>'">
							Detail
						</button> -->
						<form method="GET" action="detail.php">
							<input type="hidden" name="code" value="<?php echo $data['buku_kode']; ?>">
							<input type="hidden" name="token_detail" value="<?php echo $_SESSION['token']; ?>">
							<button type="submit" class="btn btn-primary" name="btndetail" value="submit">Detail</button>
						</form>
						

						<!-- button untuk ke halaman edit -->
						<!-- <button type="submit" class="btn btn-warning"  name="btntoedit"
						onclick="location.href='edit.php?code=<?php echo $data['buku_kode']; ?>'">
							Edit
						</button> -->

						<form method="GET" action="edit.php">
							<input type="hidden" name="code" value="<?php echo $data['buku_kode']; ?>">
							<input type="hidden" name="token_edit" value="<?php echo $_SESSION['token']; ?>">
							<button type="submit" class="btn btn-warning" name="btntoedit" value="submit">Edit</button>
						</form>
						

						<!-- button untuk menghapus data -->
						<!-- <button type="submit" class="btn btn-danger" name="btnhapus"
						onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?') 
								? window.location.href='hapus_data.php?code=<?php echo $data['buku_kode']; ?>' 
								: false;" >
							Hapus
						</button> -->

						<form method="GET" action="hapus_data.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
							<input type="hidden" name="code" value="<?php echo $data['buku_kode']; ?>">
							<input type="hidden" name="token_hapus" value="<?php echo $_SESSION['token']; ?>">
							<button type="submit" class="btn btn-danger" name="btnhapus" value="submit">Hapus</button>
						</form>
					</td>
				</tr>
				
				<?php 
				endwhile; 
				
				?>

            </table>

			<ul class="pagination justify-content-center">
			  <li class="page-item"><a class="page-link" href="#">Previous</a></li>
			  <li class="page-item"><a class="page-link" href="#">1</a></li>
			  <li class="page-item"><a class="page-link" href="#">2</a></li>
			  <li class="page-item"><a class="page-link" href="#">3</a></li>
			  <li class="page-item"><a class="page-link" href="#">Next</a></li>
			</ul>

		</div>
	</div>
</div>
</body>
</html>