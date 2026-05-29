<?php
include 'config.php';
$mysqli = mysqli_connect($hostname, $username, $password, $databasename);

if (isset($_POST['submit'])) {
    $Rollno = $_POST['id'];
    $name = $_POST['name'];
    $fname = $_POST['fathername'];
    $Department = $_POST['department'];
    $year = $_POST['year'];
    $Reason = $_POST['reason'];
    $contact = $_POST['contact'];

    // Check if the user with the given roll number already exists
    $checkExistingQuery = mysqli_query($mysqli, "SELECT * FROM bono WHERE Rollno = '$Rollno'");
    $existingRows = mysqli_num_rows($checkExistingQuery);

    if ($existingRows > 0) {
        // User with the given roll number already exists
        echo '<div style="width: 50%; margin: 0 auto; text-align: center;">
		<div style="background-color: red; color: white; padding: 10px; border-radius: 10px; font-weight: bold; font-family: Calibri; font-size: 25px;">
		Roll number already exists<br>Please choose a different one.
		</div>
		<script>
    setTimeout(function() {
        window.location.href = "cscbono.php"; // Redirect to the new application after 1.5 seconds
    }, 2000); // 1500 milliseconds = 1.5 seconds
	</script>
    </div>';
    } else {
        // Proceed with the insertion of a new record
        $target_dir = "photo/";
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                echo "<center><b>The Id proof has been uploaded.</b><br></center>";
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        // Insert new record
        $result = mysqli_query($mysqli, "INSERT INTO bono VALUES (NULL,'$name','$Rollno','$fname','$Department','$year','$Reason','$target_file','$contact','0')");

        if ($result) {
            header("Location:succes.php");
            //echo "<center><br><b>User Registered Successfully</b></center>";
        } else {
            echo "Something went wrong, data not stored";
        }
    }
}
?>
