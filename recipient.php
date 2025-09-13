<?php
include './db_query/config.php';

// Check if user is logged in and has a user ID stored in the session
if (!isset($_SESSION['user_id'])) {
    die("Access denied: You must log in to view your transactions.");
}

$userId = $_SESSION['user_id']; // Get the user ID from the session

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Transactions</title>
    <link rel="stylesheet" href="path/to/bootstrap.css">
</head>

<body>
    <?php include './navigation/navlinks.php'; ?>
    <div class="container bg-white py-1">
        <style>
            table {
                margin-top: 120px;
            }
        </style>
        <table class="table text-center" border="2">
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
                // SQL query with a WHERE clause to filter transactions for the logged-in user
                $sql = "SELECT transaction.ordered, users.firstname, products.product_name, products.price, transaction.tran_qty, transaction.total, transaction.status 
                        FROM users 
                        INNER JOIN transaction ON users.id = transaction.user_id 
                        INNER JOIN products ON transaction.product_id = products.product_id 
                        WHERE users.id = ?"; // Add condition to filter by logged-in user

                // Prepare and execute the statement
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $userId); // Bind the user ID as an integer
                $stmt->execute();
                $result = $stmt->get_result(); 

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $ordered = date('F j, Y', strtotime($row['ordered']));
                        $firstname = htmlspecialchars($row['firstname']);
                        $product_name = htmlspecialchars($row['product_name']);
                        $product_price = htmlspecialchars($row['price']);
                        $purchase_qty = htmlspecialchars($row['tran_qty']);
                        $purchase_total = htmlspecialchars($row['total']);
                        $status = $row['status']; // Get the status from the row
                        if(empty($status)){
                            $status = "Pending";
                        }
                        // Display the transaction details
                        echo "<tr>";
                        echo "<td>" . $ordered . "</td>";
                        echo "<td>" . $firstname . "</td>";
                        echo "<td>" . $product_name . "</td>";
                        echo "<td>₱" . $product_price . "</td>";
                        echo "<td>" . $purchase_qty . "</td>";
                        echo "<td>₱" . $purchase_total . "</td>";
                        echo "<td class='text-danger'>" . htmlspecialchars($status) . "</td>"; // Display status
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No transactions found for this user.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>
