<?php
@session_start();
// Database connection
$servername = "localhost"; 
$usernameDB = "root"; 
$passwordDB = ""; 
$dbname = "watson_db"; 

// Create connection
$conn = new mysqli($servername, $usernameDB, $passwordDB, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>