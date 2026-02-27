<!-- 
	Ini adalah halaman form untuk mengedit data buku
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 27/05/2023 
-->

<?php 
require_once('ceksesi.php');

require_once '../config/koneksi.php';
require_once 'edit_data.php';

//untuk mengambil data kode
$code = $_GET['code'];

//menampiklan data sesuai kode buku
$buku = mysqli_query($connect, "SELECT * FROM t_buku WHERE buku_kode='$code'");
$data = mysqli_fetch_assoc($buku);

//untuk memecah array genre menjadi string
$genre = explode(", ", $data['buku_genre']);

//alert jika data berhasil diedit atau tidak
if(isset($_POST['btnedit'])){
	if(edit($_POST) > 0){
		echo "<script>
			alert('Data Berhasil Diedit');
			document.location.href='list.php';
		</script>";
	} else{
		echo "<script>
			alert('Data Gagal Diedit');
			document.location.href='list.php';
		</script>";
	}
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

	<h3>Edit Data Buku</h3>

	<form class="form" method="POST" action="" enctype="multipart/form-data">
		<div class="row">
			<div class="col-sm-4 pr-5">

				<!-- KODE BUKU -->
				<h6 class="mt-4">Kode Buku :</h6>
				<input type="text" class="form-control" name="txtkode" value="<?= $data['buku_kode'] ?>" readonly>

				<!-- JUDUL BUKU -->
				<h6 class="mt-4">Judul Buku :</h6>
				<input type="text" class="form-control" name="txtjudul" value="<?= $data['buku_judul'] ?>">

				<!-- PENERBIT BUKU -->
				<h6 class="mt-4">Penerbit Buku :</h6>
				<select class="form-control" name="slpenerbit">
					<option>
                        Pilih Penerbit
                    </option>

					<option value="Pastel Books (Mizan)"
                        <?=$data['buku_penerbit']=="Pastel Books (Mizan)" ? "selected" : ""?> >
                        Pastel Books (Mizan)
                    </option>

					<option value="Gramedia"
                        <?=$data['buku_penerbit']=="Gramedia" ? "selected" : ""?> >
                        Gramedia
                    </option>

					<option value="Erlangga"
                        <?=$data['buku_penerbit']=="Erlangga" ? "selected" : ""?> >
                        Erlangga
                    </option>

					<option value="Elex Media Komputindo"
                        <?=$data['buku_penerbit']=="Elex Media Komputindo" ? "selected" : ""?> >
                        Elex Media Komputindo
                    </option>
				</select>

				<!-- STOK BUKU -->
				<h6 class="mt-4">Stok Buku :</h6>
				<input type="number" class="form-control" name="numstok" value="<?= $data['buku_stok'] ?>">

			</div>

			<div class="col-sm-4 pl-5">

				<!-- JENIS BUKU -->
				<h6 class="mt-4">Jenis Buku :</h6>
				<input type="radio" class="form-check-input" name="rdjenis" id="religi" value="Religi" 
                    <?=$data['buku_jenis']=="Religi" ? "checked" : ""?> >
				<label for="religi">Religi</label>

				<br><input type="radio" class="form-check-input" name="rdjenis" id="pendidikan" value="Pendidikan" 
                    <?=$data['buku_jenis']=="Pendidikan" ? "checked" : ""?> >
				<label for="pendidikan">Pendidikan</label>

				<br><input type="radio" class="form-check-input" name="rdjenis" id="novel" value="Novel" 
                    <?=$data['buku_jenis']=="Novel" ? "checked" : ""?> >
				<label for="novel">Novel</label>

				<br><input type="radio" class="form-check-input" name="rdjenis" id="komik" value="Komik" 
                    <?=$data['buku_jenis']=="Komik" ? "checked" : ""?> >
				<label for="komik">Komik</label>

				<br><input type="radio" class="form-check-input" name="rdjenis" id="cerpen" value="Cerpen"
                <?=$data['buku_jenis']=="Cerpen" ? "checked" : ""?> >
				<label for="cerpen">Cerpen</label>

				<!-- GENRE BUKU -->
				<h6 class="mt-4">Genre Buku :</h6>
				
				<input type="checkbox" class="form-check-input" name="cbgenre[]" id="ilmu" value="Ilmu Pengetahuan" 
                    <?php if(in_array("Ilmu Pengetahuan",$genre)) echo 'checked="checked"'; ?>>
				<label for="ilmu">Ilmu Pengetahuan</label>
				
				<br><input type="checkbox" class="form-check-input" name="cbgenre[]" id="romantis" value="Romantis" 
                    <?php if(in_array("Romantis",$genre)) echo 'checked="checked"'; ?> >
				<label for="romantis">Romantis</label>

				<br><input type="checkbox" class="form-check-input" name="cbgenre[]" id="komedi" value="Komedi"
                    <?php if(in_array("Komedi",$genre)) echo 'checked="checked"'; ?> >
				<label for="komedi">Komedi</label>

				<br><input type="checkbox" class="form-check-input" name="cbgenre[]" id="horor" value="Horor"
                <?php if(in_array("Horor",$genre)) echo 'checked="checked"'; ?> >
				<label for="horor">Horor</label>

				<br><input type="checkbox" class="form-check-input" name="cbgenre[]" id="aksi" value="Action" 
                    <?php if(in_array("Action",$genre)) echo 'checked="checked"'; ?> >
				<label for="aksi">Action</label>
			</div>

			<div class="col-sm-4">

				<!-- GAMBAR BUKU -->
				<!-- menampilkan gambar buku, 
				jika tidak memiliki gambar maka akan di isi gambar default -->
				<h6 class="mt-4">Gambar Buku :</h6>
				<input type="hidden" name="gambarlama" value="<?= $data['buku_gambar'] ?>">
				<input type="file" name="filegambar">
				<img src="../assets/upload/
							<?php if($data["buku_gambar"] == ""):
								echo "default.jpg";
								else:
									echo $data["buku_gambar"];
								endif;
							?>" 
							class="rounded" style="width:80px; margin-top:10px;"
						>

				<!-- SINOPSIS BUKU -->
				<h6 class="mt-4">Sinopsis Buku :</h6>
				<textarea class="form-control" name="tasinopsis" ><?= $data['buku_sinopsis'] ?></textarea>
					
			</div>

			<!-- SUBMIT -->
			<button type="submit" class="btn btn-primary mt-4" name="btnedit">Edit Data</button>

		</div>
	</form>
</div>

</body>
</html>