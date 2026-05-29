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
    <title>Bonafide Registration Form</title>
    <!-- Add Bootstrap CSS link -->
    <link rel="website icon" type="png" href="https://erp.aactni.edu.in/img/site_logo/aac-logo.png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
     .aac_logo{
        height:100px;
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
    body{
       /* background-color: #fff8dc;*/
    }
    .form-container
    {
        border-radius:10px;
        
    }
/* .form-container{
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
    <div id="nav" class="bg-primary text-white py-2">
        <div class="container">
            
               <center> <img class="aac_logo" src="https://erp.aactni.edu.in/img/site_logo/aac-logo.png" alt="AAC Logo">
            </a>
            <div align="center" class="erp_head_title">
                <br>
                <font style="font-size: 24pt;font-weight: bold;">ARUL ANANDAR COLLEGE (AUTONOMOUS)</font>
                <br><font style="font-size: 10pt;font-weight: bold;">(AFFILIATED TO MADURAI KAMARAJ UNIVERSITY)</font>
                <br><font style="font-size: 11pt;font-weight: bold;">KARUMATHUR - 625 514, MADURAI</font>
                <br><font style="font-size: 12pt; font-weight: bold;">ERP PORTAL</font>
                <br></center>
                <font></font>
                <br>
            </div>
        </div>
    </div>


                <div class="container shadow-lg p-3 mt-5 bg-white border border-dark rounded">
                <form class="form-container p-4" action="cer.php" method="post" enctype="multipart/form-data">
                    <img class="aac_logo_form" src="https://erp.aactni.edu.in/img/site_logo/aac-logo.png" alt="AAC Logo">
                    <h1 class="text-center mt-4">BONAFIDE REGISTER FORM</h1>
                    
                    <div class="form-group">
                            <label for="id"><b>Rollno:</b></label>
                            <input type="text" class="form-control" name="id" id="id" placeholder="~~Enter the valid Rollno~~" required pattern="[0-9,A-Z,a-z]{8}">
                        </div>

                        <div class="form-group">
                            <label for="name"><b>Name:</b></label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="~~Enter your name~~" required>
                        </div>

                        <div class="form-group">
                        <label for="fathername"><b>Father Name:</b></label>
                        <input type="text" class="form-control" name="fathername" id="fathername" placeholder="~~Enter your Father name~~" required>
                        </div>

                        <div class="form-group">
                            <label for="year"><b>Year:</b></label>
                            <div>
                                <label class="mr-3"><input type="radio" value="I " name="year" required>I Year</label>
                                <label class="mr-3"><input type="radio" value="II " name="year" required>II Year</label>
                                <label class="mr-3"><input type="radio" value="III " name="year" required>III Year</label>
                            </div>
                        </div>

                        <div class="form-group col-6">
                            <label for="degree"><b>Degree:</b></label><br>
                            <label class="mr-3"><input type="radio" name="degree" value="UG" id="ugRadio" required>UG</label>
                            <label class="mr-3"><input type="radio" name="degree" value="PG" id="pgRadio" required>PG</label>
                        </div>

                    
                        <div class="form-group">
                            <label for="department"><b>Department:</b></label>
                            <select class="form-control" name="department" id="department">
                                <option value="0">~Select a Department~</option>
                                <option value="B.A. History">History</option>
                                <option value="B.A. Economics">Economics</option>
                                <option value="B.A. Philosophy">Philosophy</option>
                                <option value="B.Sc. Mathematics">Mathematics</option>
                                <option value="B.Sc. Physics">Physics</option>
                                <option value="B.Sc. Chemistry">Chemistry</option>
                                <option value="B.Sc. Rural Development Science">Rural Development Science</option>
                                <option value="B.A. Tamil Literature">Tamil Literature</option>
                                <option value="B.A. English Literature">English Literature</option>
                                <option value="B.COM(CA) Commerce with CA">Commerce with CA</option>
                                <option value="B.B.A. Business Administration">Business Administration</option>
                                <option value="B.SC. Information Technology & Management">Information Technology & Management</option>
                                <option value="B.SC. Physical Education">Physical Education</option>
                                <option value="B.SC. Computer Science And Application">Computer Science And Application</option>
                                <option value="B.SC. Food Science And Technology">Food Science And Technology</option>
                                <option value="">~PG DEPARTMENTS~</option>
                                <option value="M.A.	Economics (Aided) "> Economics (Aided) </option>
                                <option value="M.A. Philosophy (Aided)"> Philosophy (Aided)</option>
                                <option value="M.Sc. Dairy Science and Rural Management	"> Dairy Science and Rural Management</option>
                                <option value="M.A English"> English</option>
                                <option value="M.Sc. Mathematics"> Mathematics</option>
                                <option value="M.Sc. Physics"> Physics</option>
                                <option value="M.Sc. Chemistry"> Chemistry</option>
                                <option value="M.C.A. Master of Computer Applications"> Master of Computer Applications</option>
                            </select>
                        </div>

                       
                        <div class="form-group">
                            <label for="reason"><b>Reason:</b></label>
                            <textarea class="form-control" cols="50" rows="5" id="reason" name="reason" placeholder="~~Enter your valid reason~~" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="photo"><b>ID Proof:</b></label>
                            <input type="file" class="form-control-file" id="photo" name="photo" accept="image/*" required>
                        </div>

                        <div class="form-group">
                            <label for="contact"><b>Contact Number:</b></label>
                            <input type="text" class="form-control" name="contact" placeholder="~~Enter your valid contact no~~" id="contact" required pattern="[0-9]{10}">
                        </div>

                        <div class="form-group text-center">
                            <input type="submit" class="btn btn-primary" name="submit" value="Register">
                        </div>
                    </form>
                </div>

    <!-- Add Bootstrap JS and jQuery links -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
