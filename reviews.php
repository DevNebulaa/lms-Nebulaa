<?php

$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "lms";      


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    

    $sql = "INSERT INTO review (name, course, review) VALUES ('$name', '$course', '$review')";

    
    if ($conn->query($sql) === TRUE) {
        echo "New review submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    
    $conn->close();
} else {

    header("Location: review.php");
    exit();
}
?>
