<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include 'header/headeradmin.php';
    include './admin_query/adminconfig.php'; ?>
    <div class="container bg-white py-1">
        <style>
            table {
                margin-top: 120px;
            }
        </style>
        <table class="table text-center" border=2>
            <thead>
                <tr>
                    <th scope="col">Ordered</th>
                    <th scope="col">Firstname</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Purchase Quantity</th>
                    <th scope="col">Purchase Total</th>
                    <th scope="col">Status</th>

                </tr>
            </thead>
            <tbody>
                <?php
                // SQL query with correct field selection
                $sql = "SELECT transaction.ordered, users.firstname, products.product_name, products.price, transaction.tran_qty, transaction.total, transaction.status 
        FROM users 
        INNER JOIN transaction ON users.id = transaction.user_id 
        INNER JOIN products ON transaction.product_id = products.product_id";

                // Prepare and execute the statement
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $ordered = date('F j, Y', strtotime($row['ordered']));
                        $firstname = $row['firstname'];
                        $product_name = $row['product_name'];
                        $product_price = $row['price'];
                        $purchase_qty = $row['tran_qty'];
                        $purchase_total = $row['total'];
                        $status = $row['status'];

                        if(empty($status)){
                            $status = "Pending";
                        } 
                        // Prepare and execute the UPDATE statement for status
                        $updateSql = "UPDATE transaction SET status = ? WHERE user_id = ? AND product_id = ?"; // Adjust the WHERE clause based on your requirements
                        $updateStmt = $conn->prepare($updateSql);
                        $updateStmt->bind_param("sii", $status, $row['user_id'], $row['product_id']); // Ensure the correct types are used

                        // Execute the update
                        if ($updateStmt->execute()) {
                            // Only display the data if the status update was successful
                            echo "<tr>";
                            echo "<td>" . $ordered . "</td>";
                            echo "<td>" . $firstname . "</td>";
                            echo "<td>" . $product_name . "</td>";
                            echo "<td>₱" . $product_price . "</td>";
                            echo "<td>" . $purchase_qty . "</td>";
                            echo "<td>₱" . $purchase_total . "</td>";
                            echo "<td class = 'text-danger'><Button type='button' class='btn btn-white text-danger' data-bs-toggle='modal' data-bs-target='#requestmodal'>" . $status . "</Button></td>";

                            echo "</tr>";
                        } else {
                            // Handle errors for the update
                            echo "<tr><td colspan='6'>Error updating status for transaction.</td></tr>";
                        }
                    }
                } else {
                    echo "<tr><td colspan='6'>No transactions found.</td></tr>";
                }
                ?>
             

                <!-- Modal -->
                <div class="modal fade" id="requestmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Order's Request</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to approve this all orders?</p>
                            </div>
                            <div class="modal-footer">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="btn-accept">Accept</button> <!-- Changed to type="submit" -->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Check if the request method is POST and if the accept button is clicked
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn-accept'])) {
                    $approve_message = "Parcel out for delivery"; 
                    // Ensure the database connection is established
                    if ($conn) {
                        // Update query to change status for all transactions
                        $sql = "UPDATE transaction SET status = ?";
                        $stmt = $conn->prepare($sql);

                        if ($stmt) {
                            $stmt->bind_param("s", $approve_message);

                            // Execute the statement and check for success
                            if ($stmt->execute()) {
                                echo "<script>alert('All orders have been approved successfully.')</script>";
                            } else {
                                echo "Error updating order status: " . $stmt->error;
                            }

                            // Close the statement
                            $stmt->close();
                        } else {
                            echo "Error preparing the SQL statement: " . $conn->error;
                        }
                    } else {
                        echo "Database connection failed: " . mysqli_connect_error();
                    }
                }
                ?>


            </tbody>
        </table>
    </div>
</body>

</html>