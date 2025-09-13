<?php
$error_mess = "";
// Include your database configuration
include './admin_query/adminconfig.php';
if (isset($_POST['gadgets-btn'])) {
    // Get the product name from the form
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $type = "electronics";

    // validation input for qty and price
    // if (!is_numeric($price) || !is_numeric($qty)) {
    //     $error_mess = "<script>alert('Price and Quantity must be numeric.')</script>";
    // } else {
    // Check if an image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Get the image file content as binary data
        $image = file_get_contents($_FILES['image']['tmp_name']);

        // Check if the file is a valid image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Prepare SQL to insert product name and image binary data into the database
            $stmt = $conn->prepare("INSERT INTO products (product_name, image,price,qty,type) VALUES (?, ?, ?, ?, ?)");

            // Check if the statement was prepared successfully
            if ($stmt) {
                // Bind the parameters
                $stmt->bind_param("sbiis", $product_name, $image, $price, $qty, $type);

                // Send the binary data for the image
                $stmt->send_long_data(1, $image);

                // Execute the statement
                if ($stmt->execute()) {
                    echo "<script>alert('Product added successfully!');</script>";
                } else {
                    echo "Error: " . $stmt->error;
                }

                // Close the statement
                $stmt->close();
            } else {
                echo "Error preparing statement: " . $conn->error;
            }
        } else {
            echo "File is not a valid image.";
        }
    } else {
        echo "Error uploading image: " . $_FILES['image']['error'];
    }
}
