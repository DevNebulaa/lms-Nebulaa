<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lms";


$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    
   

    $sql = "INSERT INTO signupdetails (Name,Email,Password) 
            VALUES ('$name',  '$email','$password')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Signup successfully done! Redirecting to login page...');</script>";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }

    mysqli_close($con);
}
?>