<?php

$host = 'localhost';
$dbname = 'pro';
$username = 'root';
$password = 'root';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input from the form
$fname = $_POST["fname"];
$lname = $_POST["lname"];
$mail = $_POST["mail"];
$dep = $_POST["dep"];
$project_desc = $_POST["project_desc"];


// Prepare and execute SQL query
$sql = "INSERT INTO proj (fname, lname, mail, dep, sug) VALUES ('$fname', '$lname','$mail','$dep','$project_desc')";

if ($conn->query($sql) === TRUE) {
    header("Location:/travel/index.html");
    echo "<script> alert('thankyou for your suggestions....');</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>

