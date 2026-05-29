<?php
// Start the session
session_start();

// Check if the user is logged in
if(!isset($_SESSION['username'])) {
    // Redirect to the login page if not logged in
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Index</title>
    <!-- Add Bootstrap CSS link -->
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
        
    .color{
        background-color: blueviolet;
    }
    
    a{
      position:relative;
      top:50px;
    }
    .button{
      width:200px;
      height:40px;
    }
    .navbar{
        position:absolute;
        left:80%;
        top:200px;
        font-weight:bold;
    }
/* body{
        background-color: #fff8dc;
    }
.form-container{
    background-color: white;
    box-shadow:7px 7px 60px #000;
    border-radius: 10px;
}
body{
    background-color: rgb(133, 241, 241);
}*/
        /* Your existing custom CSS styles here */
       
    </style>
</head>
<body>
    <div  class=" container-fluid bg-primary text-white py-2">
        <div class="container-fluid container">
            
                <img class="aac_logo" src="https://erp.aactni.edu.in/img/site_logo/aac-logo.png" alt="AAC Logo">
            </a>
            <div align="center" class="erp_head_title">
                <br>
                <font style="font-size: 24pt;font-weight: bold;">ARUL ANANDAR COLLEGE (AUTONOMOUS)</font>
                <br><font style="font-size: 10pt;font-weight: bold;">(AFFILIATED TO MADURAI KAMARAJ UNIVERSITY)</font>
                <br><font style="font-size: 11pt;font-weight: bold;">KARUMATHUR - 625 514, MADURAI</font><a href="gen/" class="text-light navbar border rounded-lg" style="text-decoration: none;">DOWNLOAD</a>
                <br><font style="font-size: 12pt; font-weight: bold;">ERP PORTAL</font> 
                <br>
               
                
 

                <br>
            </div>
        </div>
    </div>
    <center>
        <a href="bono.php" class="btn btn-outline-success button">Bonafide certificate</a><br><br>
        <a href="atten.php" class="btn btn-outline-success button">Attendance certificate</a><br><br>
        <a href="cscbono.php" class="btn btn-outline-danger button">CSC BONAFIDE</a>

    </center>


    <!-- Add Bootstrap JS and jQuery links -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
