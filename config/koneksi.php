<!-- 
	untuk mengkoneksikan halaman ke database
	@author: muhammad rafisyah rizkiyawan
	@class: xi rpl a
	@nis: 212210200
	@timestamps: 23/05/2023 
 -->

<?php 

$host = "localhost";
$username = "root";
$password = "";
$db = "perpustakaan";

// untuk mengkoneksikan ke database
$connect = mysqli_connect($host, $username, $password, $db);

?>