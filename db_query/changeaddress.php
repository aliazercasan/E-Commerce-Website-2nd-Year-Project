<?php

include 'db_query/config.php';

if (isset($_POST['newaddress-btn']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_address = $_POST['newaddress'];
    $email = $_SESSION['email']; // Ensure email is set in the session

    // Check if the email exists
    $select_sql = "SELECT address FROM users WHERE email = ?";
    $stmt = $conn->prepare($select_sql);
    if ($stmt === false) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update address
        $update_sql = "UPDATE users SET address = ? WHERE email = ?";
        $update_stmt = $conn->prepare($update_sql);
        if ($update_stmt === false) {
            die("Prepare failed: " . htmlspecialchars($conn->error));
        }
        $update_stmt->bind_param("ss", $new_address, $email);
        if ($update_stmt->execute()) {
            echo "<script>alert('Address successfully updated. Log out first to see the changes')</script>";
        } else {
            echo "<script>alert('Error updating address.')</script>";
        }
        $update_stmt->close();
    } else {
        echo "<script>alert('Invalid request.')</script>";
    }

    $stmt->close();
} else {
}
?>
