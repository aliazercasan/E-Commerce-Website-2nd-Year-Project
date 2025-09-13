<?php
include 'adminconfig.php';

$Gtotal_users = 0;  // Initialize total users variable

// SQL query to count all users
$sql = "SELECT COUNT(*) as total_users FROM users";
$result = $conn->query($sql);

// Fetch the result and display it
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $Gtotal_users = $row['total_users'];
} else {
    $Gtotal_users = "Users not found";
}

// Optional: If you want to count only active users
$Gactive_users = 0;
$sql_active = "SELECT COUNT(*) as active_users FROM users WHERE status = 'active'";
$result_active = $conn->query($sql_active);

if ($result_active->num_rows > 0) {
    $row_active = $result_active->fetch_assoc();
    $Gactive_users = $row_active['active_users'];
} else {
    $Gactive_users = "Active users not found";
}

$conn->close();

?>