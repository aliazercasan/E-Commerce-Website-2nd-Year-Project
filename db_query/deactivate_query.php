<?php
include 'userlogin.php';
//Deactivate Query
$deact_mess ="";
if (isset($_POST['deactivate'])) {
    $deact_email = "Deactivated";
    $deact_password = "Deactivated";
    $status = "Deactivated";

    // Ensure user_id is being retrieved from the session correctly
    $user_id = $_SESSION['user_id'] ?? null;  

    if ($user_id) {
        // Prepare the UPDATE statement
        $stmt = $conn->prepare("UPDATE users SET email = ?, password = ?, status = ? WHERE id = ?");

        $stmt->bind_param("sssi", $deact_email, $deact_password, $status, $user_id);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location:index.php");
         
             
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error: User ID not found in the session.";
    }
}
?>