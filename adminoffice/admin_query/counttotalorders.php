   <?php
    include './admin_query/adminconfig.php';
    $total_orders = "";
    $sql = "SELECT COUNT(trans_id) AS total_orders FROM transaction";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_orders = $row['total_orders'];
    } else {
        $total_orders = "Orders not found";
    }
    ?>