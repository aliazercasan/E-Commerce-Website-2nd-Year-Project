<?php
@session_start();
include './admin_query/adminconfig.php';

// Start the session

if (isset($_POST['men-btn'])) {
    // Get the product name from the form
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $type = "shirt";

    // Check if an image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Get the image file content as binary data
        $image = file_get_contents($_FILES['image']['tmp_name']);

        // Check if the file is a valid image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Prepare SQL to insert product name and image binary data into the database
            $stmt = $conn->prepare("INSERT INTO products (product_name, image, price, qty, type) VALUES (?, ?, ?, ?, ?)");

            // Check if the statement was prepared successfully
            if ($stmt) {
                // Bind the parameters
                $stmt->bind_param("sbiis", $product_name, $image, $price, $qty, $type);

                // Send the binary data for the image
                $stmt->send_long_data(1, $image);

                // Execute the statement
                if ($stmt->execute()) {
                    // Get the last inserted product ID
                    $product_id = $conn->insert_id;

                    // Store the product ID in the session
                    $_SESSION['product_id'] = $product_id;
                    @$_SESSION['qty'] = $product_qty;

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
