<?php
//this is the connection to sql
include 'db_query/config.php';

if (isset($_POST['forgot-btn']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $new_password = $_POST['new-password'];
    @$confirm_password = $_POST['confirm-password']; // Corrected the spelling of 'confirm-password'

    // Validation
    if ($new_password != $confirm_password) {
        echo "<script>alert('Passwords do not match.')</script>";
    } else if (strlen($new_password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long');</script>";
    } else if (!preg_match('/[A-Z]/', $new_password) || !preg_match('/[\W]/', $new_password)) {
        echo  "<script>alert('Password must contain at least one uppercase letter and one special character.');</script>";
    } else {
        // Check if the user exists
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            die("Prepare failed: " . htmlspecialchars($conn->error));
        }
        $stmt->bind_param("s", $email); // Use email instead of username
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

            // Update the password
            $update_sql = "UPDATE users SET password = ? WHERE email = ?";
            $update_stmt = $conn->prepare($update_sql);
            if ($update_stmt === false) {
                die("Prepare failed: " . htmlspecialchars($conn->error));
            }
            $update_stmt->bind_param("ss", $hashed_password, $email);
            if ($update_stmt->execute()) {
                echo "<script>alert('Password successfully updated.')</script>";
            } else {
                echo "<script>alert('Error updating password.')</script>";
            }
            $update_stmt->close();
        } else {
            echo "<script>alert('Email not found.')</script>";
        }

        $stmt->close();
    }
}
?>
