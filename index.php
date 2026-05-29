<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="website icon" type="png" href="https://erp.aactni.edu.in/img/site_logo/aac-logo.png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
     .aac_logo{
        position :relative;
        height:100px;
        left:45%;
         }
     .aac_logo_form{
        position :relative;
        height:70px;
        left:45%;
         }
         #nav{
        position:relative;
      background-color:#01579B;
    }
    .color{
        background-color: blueviolet;
    }
   
    name{
    color:red;
}
.navbar{
        position:absolute;
        left:80%;
        top:200px;
        font-weight:bold;
    }
    </style>
</head>
<body>
    <div id="nav" class="bg-primary text-white py-2">
        <div class="container">
            
                <img class="aac_logo" src="https://erp.aactni.edu.in/img/site_logo/aac-logo.png" alt="AAC Logo">
            </a>
            <div align="center" class="erp_head_title">
                <br>
                <font style="font-size: 24pt;font-weight: bold;">ARUL ANANDAR COLLEGE (AUTONOMOUS)</font>
                <br><font style="font-size: 10pt;font-weight: bold;">(AFFILIATED TO MADURAI KAMARAJ UNIVERSITY)</font>
                <br><font style="font-size: 11pt;font-weight: bold;">KARUMATHUR - 625 514, MADURAI</font><a href="admin/" class="text-light navbar border rounded-lg" style="text-decoration: none;">ADMIN</a>
                <br><font style="font-size: 12pt; font-weight: bold;">ERP PORTAL</font>
                <br>
                <font></font>
                <br>
            </div>
        </div>
    </div>

    <div class="container mt-5">
    <div class="row justify-content-center">
    <div class="col-md-8">
    <div class="container shadow-lg p-3 mb-5 bg-black rounded">
      <form class="form-container p-4" method="post">

        <div  class="form-group"><b>User</b></div>
        <input class="form-control" type="text" name="username" autofocus="true" autocomplete="off">

        <div  class="form-group"><b>Password</b></div>
        <input class="form-control" type="password" name="password" autofocus="true" autocomplete="off">
        <br>

        <div class="form-group text-center">
        <input class="btn btn-primary" type="submit" name="submit" value="Submit">
        </div>
      </form>

      
<div class="font" align="center">
<?php
        session_start();

        if(isset($_POST['submit'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $conn = mysqli_connect("localhost","root","","certifi");
            $query = "SELECT * FROM login WHERE username = '$username' AND password = '$password'";
            $result = mysqli_query($conn, $query);
            if(mysqli_num_rows($result) > 0) {
                $_SESSION['username'] = $username;
                header("Location: user.php");
            } else {
                echo "<br><name><h4>Username or password is incorrect.</h4><br>";
            }
        }
        ?>
</div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
