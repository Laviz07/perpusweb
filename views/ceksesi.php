<?php 
error_reporting(0);

session_start();

if(!isset($_SESSION["id"]) && !isset($_SESSION["nama"])) {
   header("location:login.php");
} 

// $_SESSION['token'] = base64_encode( openssl_random_pseudo_bytes(32));

?>