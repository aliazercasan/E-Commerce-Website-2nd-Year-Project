<?php
@session_start();
include 'db_query/config.php';

if (isset($_POST['login']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basic password validation
    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.');</script>";
    } else if (!preg_match('/[A-Z]/', $password) || !preg_match('/[\W]/', $password)) {
        echo "<script>alert('Password must contain at least one uppercase letter and one special character.');</script>";
    } else {
        // Prepare SQL query to fetch user details
        $stmt = $conn->prepare("SELECT id,firstname,lastname,email,phonenumber,address,password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verify password
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables after successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phonenumber'] = $user['phonenumber'];
            $_SESSION['address'] = $user['address'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit();
        } else {
            // Display error if login fails
            echo "<script>alert('Wrong email or password.');</script>";
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();
    }
}
