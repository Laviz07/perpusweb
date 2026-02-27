<!-- 
	Ini adalah halaman yang berisi function untuk menghapus data buku
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 24/05/2023 
-->

<?php

require_once('../config/koneksi.php');

//cek apakah sudah menerima code dari tombol hapus atau belum
//jika belum maka akan ke halaman list
// if (!isset($_REQUEST["code"])) {
//     header("Location: list.php");
//     exit;
// }

if (!empty($_GET["btnhapus"]) && $_SESSION['token'] == $_GET['token_hapus']) {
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

//untuk menghapus data
function hapus($code){

    global $connect;

    $query = mysqli_query($connect, "DELETE FROM t_buku WHERE buku_kode = '$code'");

    return mysqli_affected_rows($connect);

}

//alert jika data gagal dihapus
if(hapus($code) > 0){
    echo "<script>
        alert('Data Berhasil Dihapus');
        document.location.href='list.php';
    </script>";
} else{
    echo "<script>
        alert('Data Gagal Dihapus');
        document.location.href='list.php';
    </script>";
}


?>