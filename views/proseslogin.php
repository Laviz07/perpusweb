<?php 
    //koneksi ke database
    require_once("../config/koneksi.php");

    //ambil data di tabel user
    //code untuk terhindar dari sql injection
    $username = mysqli_real_escape_string($connect, $_POST['txtuser']);
    $password = mysqli_real_escape_string($connect, $_POST['txtpass']);

    $sql = "SELECT * FROM t_user WHERE username ='$username'";
    $query = mysqli_query($connect, $sql);
    $hitungquery = mysqli_num_rows($query);

    // var_dump($hitungquery); die();

    //periksa apakah ada user yg sama kriterianya dengan yg login
    if($hitungquery < 1){
        echo"<script>window.location='login.php'</script>"; 
    } else {
        $data = mysqli_fetch_assoc($query);
        $hashed = $data['password'];
        // var_dump($hashed, $password, $hashed); die();

        //jika ada maka periksa password sama atau tidak
        if(password_verify($password, $hashed)){ 
        /*jika sudah sama username dan password sesuai database, 
        maka buat session user baru sesuai dengan akun */
            session_start();

            $_SESSION["id"] = $data["id"];
            $_SESSION["nama"] = $data["namalengkap"];

            //alihkan ke alaman selanjutnya
            echo"<script>window.location='list.php'</script>";  
            die();
            
        //kalau salah kembali ke halaman login
        }else{
            echo"<script>alert('Username atau Password salah')</script>";  
            echo"<script>window.location='login.php'</script>";  
        }
    }


    // $username = "admin";
    // $password = "admin123";

    // if($username == $_POST["txtuser"] && $password == $_POST["txtpass"]){
    //     session_start();
    //     $_SESSION["user"] = $username;
    //     setcookie("PHPSESSID", $_COOKIE["PHPSESSID"], time() + (60*30), "/");
    //     echo "<script>window.location='list.php'</script>";
    // } else{
    //     echo "<script>window.location='login.php'</script>";
    // }


?>