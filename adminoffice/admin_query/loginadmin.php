<?php
session_start(); // Start the session to store user data
include 'adminconfig.php';

if (isset($_POST['login']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.');</script>";
    } else {
        // Prepare SQL query
        $stmt = $conn->prepare("SELECT admin_id, firstname, lastname, email, phonenumber, address, password FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verify password
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables after successful login
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phonenumber'] = $user['phonenumber'];
            $_SESSION['address'] = $user['address'];

            // Redirect to admin dashboard
            header("Location: dashboardadmin.php");
            exit();
        } else {
            // If login fails, show error message
            $message = "Wrong email or password.";
            echo "<script>alert('$message');</script>";
        }

        $stmt->close();
        $conn->close();
    }
}
?>
