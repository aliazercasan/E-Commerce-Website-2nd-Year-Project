<?php include '../db_query/config.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <?php
    // Variables to prevent undefined variables
    $price_tag = $quantity = 0;
    $productid = 0;

    // Prepare and execute the SQL statement to retrieve products
    $sql = "SELECT product_id, product_name, image, price, qty, type FROM products WHERE type = 'shirt'";
    $result = $conn->query($sql);

    // Check if there are products to display
    if ($result && $result->num_rows > 0) {
        echo '<div class="container mt-5">';
        echo '<h2 class="text-center my-4">Men\'s Apparel Collection</h2>';
        echo '<div class="row">';

        // Fetch and display each product
        while ($row = $result->fetch_assoc()) {
            $product_id = $row['product_id'];
            $product_name = htmlspecialchars($row['product_name']);
            $image_data = $row['image'];
            $price_tag = htmlspecialchars($row['price']);
            $quantity = htmlspecialchars($row['qty']);

            // Display product name and image
            echo '<div class="col-md-4 mb-4 text-center">';
            echo '<div class="card">';
            if (!empty($image_data)) {
                echo '<img src="data:image/jpeg;base64,' . base64_encode($image_data) . '" class="card-img-top w-50 rounded mx-auto d-block mt-4" alt="' . $product_name . '">';
            } else {
                echo '<img src="default-image.jpg" class="card-img-top w-50 rounded mx-auto d-block mt-4" alt="Default Image">';
            }
            echo '<div class="card-body">';
            echo '<h5 class="card-title text-center mt-3">' . $product_name . '</h5>';
            echo '<h6 class="card-title text-center mt-3">Price: ₱' . $price_tag . '.00</h6>';
            echo '<h6 class="card-title text-center mt-3">Stocks: ' . $quantity . '</h6>';
            echo '<button class="btn btn-warning w-50 my-3" data-bs-toggle="modal" data-bs-target="#transactionModal' . $product_id . '">Buy <i class="bi bi-bag-fill ms-2"></i></button>';
            echo '</div>';
            echo '</div>';
            echo '</div>';

            // Modal for transaction
            echo '<div class="modal fade" id="transactionModal' . $product_id . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">';
            echo '  <div class="modal-dialog">';
            echo '      <div class="modal-content">';
            echo '          <div class="modal-header">';
            echo '              <h1 class="modal-title fs-5" id="exampleModalLabel">' . $product_name . '</h1>';
            echo '              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
            echo '          </div>';
            echo '          <div class="modal-body">';
            echo '              <form action="' . htmlspecialchars($_SERVER['PHP_SELF']) . '" method="post">';
            echo '                  <div class="mb-3 text-center">';
            echo '                      <img src="data:image/jpeg;base64,' . base64_encode($image_data) . '" alt="' . $product_name . '" width="120"><br>';
            echo '                      <label for="recipient-name" class="col-form-label fw-semibold fs-5">Price:₱ ' . $price_tag . '.00</label>';
            echo '                  </div>';
            echo '                  <div class="mb-3">';
            echo '                      <input type="hidden" name="product_id" value="' . $product_id . '">';
            echo '                      <input type="text" placeholder="Quantity" class="form-control" name="quantity" required>';
            echo '                  </div>';
            echo '          </div>';
            echo '          <div class="modal-footer">';
            echo '              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>';
            echo '              <button type="submit" class="btn btn-warning" name="ordernow">Order Now</button>';
            echo '          </div>';
            echo '              </form>';
            echo '      </div>';
            echo '  </div>';
            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="container mt-5"><h4 class="text-center">No products available.</h4></div>';
    }
    ?>

    <?php
    if (isset($_POST['ordernow']) && $_SERVER['REQUEST_METHOD'] == 'POST') {

        // Check if user is logged in
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
        } else {
            echo '<script>alert("You need to log in to make an order.");</script>';
            exit();
        }

        $product_id = $_POST['product_id'];
        $tran_qty = abs($_POST['quantity']);

        // Validation in input quantity
        if (is_numeric($tran_qty)) {

                // Check if the product exists in the products table
                $check_product_sql = "SELECT * FROM products WHERE product_id = ?";
                $check_stmt = $conn->prepare($check_product_sql);
                $check_stmt->bind_param("i", $product_id);
                $check_stmt->execute();
                $result = $check_stmt->get_result();

                if ($result->num_rows === 0) {
                    echo '<script>alert("Product does not exist.");</script>';
                    $check_stmt->close();
                    $conn->close();
                    exit();
                }

                $row = $result->fetch_assoc();
                $product_qty = $row['qty'];
                $price = $row['price'];

                if ($tran_qty > $product_qty) {
                    echo '<script>alert("Not enough stock available.");</script>';
                } else {

                    // Calculate the remaining stock after the order
                    $stocks_remaining = $product_qty - $tran_qty;

                    // Update the products table with the new stock count
                    $update_sql = "UPDATE products SET qty = ? WHERE product_id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("ii", $stocks_remaining, $product_id);

                    if ($update_stmt->execute()) {

                        $grandtotal = $tran_qty * $price;

                        // Insert the transaction into the transaction table
                        $insert_sql = "INSERT INTO transaction (user_id, product_id, tran_qty, total) VALUES (?, ?, ?, ?)";
                        $insert_stmt = $conn->prepare($insert_sql);
                        $insert_stmt->bind_param("iiii", $user_id, $product_id, $tran_qty, $grandtotal);

                        if ($insert_stmt->execute()) {
                            echo '<script>alert("Transaction recorded successfully!");</script>';
                        } else {
                            echo '<script>alert("Error: ' . $insert_stmt->error . '");</script>';
                        }

                        $insert_stmt->close();
                    } else {
                        echo '<script>alert("Error updating stock: ' . $update_stmt->error . '");</script>';
                    }
                }
        } else {
            echo '<script>alert("Invalid quantity.");</script>';
        }
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>