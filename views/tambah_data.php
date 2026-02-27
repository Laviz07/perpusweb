<!-- 
	untuk menambahkan data buku ke database
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 23/05/2023 
-->

<?php
require_once('ceksesi.php');

require_once('../config/koneksi.php');

//jika button tidak disubmit maka akan beralih ke halaman form
if(!isset($_POST['btnsimpan'])){
    header('location:form.php');
}

    $kode = htmlspecialchars($_POST['txtkode']);
    $judul = htmlspecialchars($_POST['txtjudul']);
    $stok = htmlspecialchars($_POST['numstok']);
    $penerbit = htmlspecialchars($_POST['slpenerbit']);
    $judul = htmlspecialchars($_POST['txtjudul']);
    $jenis = htmlspecialchars($_POST['rdjenis']);
    $genre = implode(', ' ,$_POST['cbgenre']);
    $sinopsis = htmlspecialchars($_POST['tasinopsis']);

    $gambar = upload();
    if(!$gambar) {
        return false;
    }

    //untuk menambahkan data ke database
    $sql = "INSERT INTO t_buku 
            values 
            ('$kode', 
            '$judul', 
            '$penerbit', 
            '$jenis', 
            '$genre', 
            '$stok', 
            '$gambar', 
            '$sinopsis') 
            ";

    $query = mysqli_query($connect, $sql);

    //alert jika data berhasil di tambahkan
    if($query) {
        echo "
        <script> 
            alert('Data Berhasil Ditambahkan'); 
            window.location='list.php';
        </script>";
    } 
    else {
        echo "
        <script> 
            alert('Data Gagal Ditambahkan'); 
            window.location='form.php';
        </script>";
        exit;
    }

//function untuk mengupload gambar
 function upload() {
        $nameFile = $_FILES['filegambar']['name'];
        $sizeFile = $_FILES['filegambar']['size'];
        $error = $_FILES['filegambar']['error'];
        $tmpName = $_FILES['filegambar']['tmp_name'];

        //cek gambah apakah sudah diupload
        if($error === 4){
            echo "
                <script> 
                    alert('pilih gambar'); 
                    window.location='form.php';
                </script>";
            return false;
        }

        //cek apakah yang diupload gambar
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

        //cek jika ukuran terlalu besar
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
