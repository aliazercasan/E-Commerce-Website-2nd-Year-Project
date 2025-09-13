<?php
include 'adminconfig.php';

$message = "";

// SQL query to count the number of users
$sql = "SELECT COUNT(role) as total_users FROM users WHERE role = 'user' "; 
$result = $conn->query($sql);

// Fetch the result and display it
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_users = $row['total_users'];

    $message = $total_users;
} else {
    $message = "Users not found";

}

$conn->close();
?>
