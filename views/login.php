<?php
  session_start();
  
  if(isset($_SESSION["id"]) && isset($_SESSION["nama"])){
      echo "<script>window.location='list.php'</script>";
  }
  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <title>Document</title>
</head>
<body>

    <form action="proseslogin.php" method="post"
    style="
        text-align:center; margin: 0;
        position: absolute; top: 45%; left: 50%; transform: translate(-50%, -50%);
        border: 2px solid black; border-radius: 20px; padding: 20px 60px;
    ">
    <h1>LOGIN DISINI</h1>

    <div class="mt-4">
        
        Username :
        <input type="text" name="txtuser" required > <br><br>

        Password :
        <input type="password" name="txtpass" required> <br><br>
    
    </div>

        <input type="submit" class="btn btn-primary" value="login">

    <div class="mt-4">
        Belum Punya Akun?
        <!-- <button class="btn" onclick="window.location='register.php'">Register</button> -->
        <a href="register.php">Register</a>
    </div>

    </form>


</body>
</html>