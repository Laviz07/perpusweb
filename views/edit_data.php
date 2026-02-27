<!-- 
	Ini adalah halaman yang berisi function untuk mengedit data buku
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 27/05/2023 
-->

<?php 

require_once '../config/koneksi.php';

//cek apakah sudah menerima code dari tombol edit atau belum
//jika belum maka akan ke halaman list
// if (!isset($_REQUEST["code"])) {
//     header("Location: list.php");
//     exit;
// }

if (!empty($_GET["btntoedit"]) && $_SESSION['token'] == $_GET['token_edit']) {
    // Token sesuai, lanjutkan ke halaman detail
    $code = $_GET["code"];
    // ... kode untuk halaman detail.php
} else {
	echo "<script>window.location='list.php'</script>";
}

//function untuk mengedit data
function edit($post){

    global $connect;

    $kode = htmlspecialchars($post['txtkode']);
    $judul = htmlspecialchars($post['txtjudul']);
    $stok = htmlspecialchars($post['numstok']);
    $penerbit = htmlspecialchars($post['slpenerbit']);
    $judul = htmlspecialchars($post['txtjudul']);
    $jenis = htmlspecialchars($post['rdjenis']);
    $genre = implode(', ' ,$post['cbgenre']);
    $sinopsis = htmlspecialchars($post['tasinopsis']);
	$gambarLama = $post['gambarlama'];
	$gambar = $_FILES['filegambar'];

	//cek apakah user ganti gambar atau tidak
	if($_FILES['filegambar']['error'] === 4){
		$gambar = $gambarLama;
	}else{
		$gambar = uploadedit();
		if (!$gambar) {
			$gambar = $gambarLama;
		}
	}
	
    //untuk mengubah data di database
    $sql = "UPDATE t_buku SET
        buku_judul = '$judul',
        buku_stok = '$stok',
        buku_penerbit = '$penerbit',
        buku_jenis = '$jenis',
        buku_genre = '$genre',
		buku_gambar = '$gambar',
        buku_sinopsis = '$sinopsis'

        WHERE buku_kode = '$kode'
    ";
    mysqli_query($connect, $sql);

    return mysqli_affected_rows($connect);
}

//function untuk mengupload gambar 
function uploadedit() {
    $nameFile = $_FILES['filegambar']['name'];
    $sizeFile = $_FILES['filegambar']['size'];
    $error = $_FILES['filegambar']['error'];
    $tmpName = $_FILES['filegambar']['tmp_name'];

    //cek apakah gambar sudah diupload
    if($error === 4){
        echo "
            <script> 
                alert('pilih gambar'); 
                window.location='form.php';
            </script>";
        return false;
    }

    //cek apakah yang diupload adalah gambar
    $eksGambarValid = ['jpg', 'jpeg', 'png'];
    $eksGambar = explode('.', $nameFile);
    $eksGambar = strtolower(end($eksGambar));
    if(!in_array($eksGambar, $eksGambarValid)){
        echo "
        <script> 
            alert('yang diupload bukan gambar'); 
            window.location='form.php';
        </script>";
        return false;
    }

    //cek jika ukuran gambar terlalu besar
    if($sizeFile > 2000000){
        echo "
        <script> 
            alert('ukuran gambar terlalu besar'); 
            window.location='form.php';
        </script>";
        return false;
    }

    //generate nama baru
    $newFileName = uniqid();
    $newFileName .= '.';
    $newFileName .= $eksGambar;

    //upload gambar
    $targetDir = '../assets/upload/';
    $targetFile = $targetDir . $newFileName;
    move_uploaded_file($tmpName, $targetFile);

    return $newFileName;

}
	
?>

