<?php
include 'config.php';
$mysqli = mysqli_connect($hostname, $username, $password, $databasename);

if (isset($_POST['submit'])) {
    $Rollno = $_POST['id'];
    $name = $_POST['name'];
    $fname = $_POST['fathername'];
    $degree = $_POST['degree'];
    $Department = $_POST['department'];
    $year = $_POST['year'];
    $Reason = $_POST['reason'];
    $contact = $_POST['contact'];

    // Check if the roll number already exists
    $checkResult = mysqli_query($mysqli, "SELECT * FROM cscbono WHERE Rollno = '$Rollno'");
 if (mysqli_num_rows($checkResult) > 0) {
        echo '<div style="width: 50%; margin: 0 auto; text-align: center;">
		<div style="background-color: red; color: white; padding: 10px; border-radius: 10px; font-weight: bold; font-family: Calibri; font-size: 25px;">
		Roll number already exists<br>Please choose a different one.
		</div>
		<script>
    setTimeout(function() {
        window.location.href = "cscbono.php"; // Redirect to the new application after 1.5 seconds
    }, 1500); // 1500 milliseconds = 1.5 seconds
	</script>
    </div>';
    } else {
        // Roll number does not exist, proceed with the insertion
        $result = mysqli_query($mysqli, "INSERT INTO cscbono VALUES (NULL,'$name','$Rollno','$fname','$degree','$Department','$year','$Reason','$contact','0')");

        if ($result) {
            header("Location:succes.php");
            //echo "<center><br><b>User Registered Successfully</b></center>";
        } else {
            echo "Something went wrong, data not stored";
        }
    }
}
?>
