<?php
include '../B-icon&scripts/icon_script.php';
include 'admin_query/countusers.php';
include 'admin_query/deactivate.php';


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
<style>
    .icon-size {
        font-size: 50px;
    }

    .bg-dashboard {
        background-color: #edebeb;
    }

    .content {
        margin-top: 110px;
    }
</style>

<body class="bg-dashboard">
    <!--Navlinks Header-->
    <?php include 'header/headeradmin.php' ?>

<!--Total Orders query-->
<?php include './admin_query/counttotalorders.php'?>;

    <!--Total Orders-->
    <div class=" d-flex align-items-center justify-content-between content mx-5" id="dashboard">
        <div class="card bg-secondary" style="width: 18rem;">
            <div class="card-body d-flex justify-content-around">
                <div class="text">

                    <h1 class="card-title fs-1 text-white"><?php echo $total_orders ?></h1>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Total Orders</h6>
                </div>
                <div class="cart">
                    <i class="bi bi-cart-check icon-size"></i>
                </div>
            </div>
        </div>

        <!--Deactivate Users Expenses-->
        <div class="card bg-danger" style="width: 18rem;">
            <div class="card-body d-flex justify-content-around">
                <div class="text">
                    <h1 class="card-title fs-1 text-white"><?php echo htmlspecialchars($number_deactivate) ?></h1>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Deactivated Users</h6>
                </div>
                <div class="cart">
                    <i class="bi bi-person-x-fill icon-size"></i>
                </div>
            </div>
        </div>

        <!--Total Total Revenue-->
        <div class="card" style="width: 18rem;">
            <div class="card-body bg-primary  d-flex justify-content-around">
                <div class="text">
                    <h1 class="card-title fs-1 text-white">20,023</h1>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Total Revenue</h6>
                </div>
                <div class="cart">
                    <i class="bi bi-bar-chart icon-size"></i>
                </div>
            </div>
        </div>

        <!--New Users-->
        <div class="card bg-success" style="width: 18rem;">
            <div class="card-body d-flex justify-content-around">
                <div class="text">
                    <h1 class="card-title fs-1 text-white"><?php echo htmlspecialchars($Gactive_users) ?></h1>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Active User's</h6>
                </div>
                <div class="cart">
                    <i class="bi bi-person icon-size"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-5 sales d-flex justify-content-between bg-white mt-4 p-3 rounded-2">
        <img src="weblogo/chart1.png" alt="">
        <img src="weblogo/chart2.png" alt="" width="650">
    </div>





    <?php include '../b-script/b-script.php' ?>
</body>

</html>