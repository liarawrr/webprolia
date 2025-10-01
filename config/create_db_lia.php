<?php
$servername = "localhost";
$username   = "root";   
$password   = "";      

// Create connection
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";

// Create database
$sql = "CREATE DATABASE db_lialia";
if ($conn->query($sql) === TRUE) {
  echo "Database <strong>db_lialia</strong> created successfully";
} else {
  echo "Error creating database db_lialia: " . $conn->error;
}

// Close connection
$conn->close();
?>

