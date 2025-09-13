<?php
include 'adminconfig.php';
$number_deactivate;
$sql = "SELECT COUNT(*) AS num_deactivate FROM users WHERE status = 'Deactivated'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_deactivates = $row['num_deactivate'];

    $number_deactivate = $total_deactivates;
} else {
    $number_deactivate = "0";
}
?>
