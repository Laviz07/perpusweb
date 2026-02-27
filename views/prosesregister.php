<?php 

require_once('ceksesi.php');

require_once('../config/koneksi.php');

$username = mysqli_real_escape_string($connect, $_POST['txtuser']);
$namalengkap = mysqli_real_escape_string($connect, $_POST['txtnama']);
$password = mysqli_real_escape_string($connect, $_POST['txtpass']);

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO t_user
values 
('$id',
'$username',
'$hash',
'$namalengkap',
'$role' 
) 
";

$query = mysqli_query($connect, $sql);
// var_dump($query); die();

// $data = mysqli_fetch_assoc($query);

if($query) {

    session_start();

    $_SESSION["id"] = mysqli_insert_id($connect);
    $_SESSION["nama"] = $namalengkap;

    if($query) {
        echo "
        <script> 
            alert('User Berhasil Ditambahkan'); 
            window.location='list.php';
        </script>";
        exit;
    } 
    else {
        echo "
        <script> 
            alert('User Gagal Ditambahkan'); 
            window.location='Register.php';
        </script>";
        exit;
    }

} 

?>