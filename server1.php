<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "lms";

$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $email = $a_POST['email'];
    $password = $_POST['password'];

    
    $sql = "SELECT * FROM signupdetails WHERE Email = '$email'";
        header("Location: index.php");
    mysqli_close($con);
}
?>