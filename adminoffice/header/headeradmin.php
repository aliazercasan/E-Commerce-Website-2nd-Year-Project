<?php
@session_start();
include '../B-icon&scripts/icon_script.php';
include 'admin_query/counttotalusers.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    .input {
        width: 690px;
        padding: 5px;
    }

    .btn-search {
        background-color: red;
        border-top-left-radius: 5px;
        border-bottom-left-radius: 5px;
        background-color: transparent;
        outline: none;
    }

    .search-wrapper {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .input {
        padding-left: 35px;
    }

    .button-icon {
        background-color: transparent;
        border: none;
        outline: none;
    }

    .right-icon {
        font-size: 26px;
        line-height: 10px;
    }

    .bg-admin {
        background: linear-gradient(to right, orange, pink);
    }

    * {
        margin: 0;
        padding: 0;
    }

    .fc {
        color: black;
    }

    .fc:hover {
        color: blue;
    }
</style>

<body>

    <div class=" bg-admin py-2 fixed-top">
        <div class="container my-3 ">
            <div class="parent d-flex align-items-center justify-content-between">
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#staticBackdrop" aria-controls="staticBackdrop">
                    <i class="bi bi-list"></i>
                </button>
                <?php
                // search bar admin query
                if (isset($_GET['btnsearch-admin'])) {
                    $search_query = strtolower(trim($_GET['searchadmin'])); 
                    $remove_center_space = str_replace(' ', '', $search_query);

                    // Define an associative array with the search keywords and corresponding category links
                    $categories = [
                        'addproducts' => './category.php',
                        'dashboard' => './dashboardadmin.php',
                    ];

                    // Check if the search query matches any category
                    if (array_key_exists($remove_center_space, $categories)) {
                        // Redirect to the matching category page
                        header("Location: " . $categories[$remove_center_space]);
                        exit(); // Ensure no further code is executed after redirection
                    } else {
                        // If no match is found, display an error or redirect to a default page
                        echo "That link is not exist &nbsp;" . htmlspecialchars($remove_center_space);
                       
                    }
                }
                ?>
                <!--search bar admin--> 
                <form action="" method="get">
                    <div class="search-wrapper d-flex">
                        <input type="text" placeholder="Navigate the buttons" class=" input form-control" name="searchadmin" />
                        <button class="bg-transparent border-0" name="btnsearch-admin"><i class="bi bi-search search-icon"></i></button>
                    </div>
                </form>
                <div class="content-left lh-1">
                    <button class="bg-transparent button-icon text-black"><i class="bi bi-envelope right-icon"></i></button>
                    <button class="bg-transparent button-icon text-black mx-4"><i class="bi bi-bell right-icon"></i></button>
                    <button class="fs-3 bg-transparent border-0 " data-bs-toggle="offcanvas" data-bs-target="#adminprofilemodal" aria-controls="offcanvasScrolling">
                        <i class="bi bi-person-circle text-primary"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!--Admin right off canvas-->
    <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="adminprofilemodal" aria-labelledby="offcanvasScrollingLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body text-center">
            <div class="form-group card pb-4 px-3 ">
                <h5 class="offcanvas-title mt-2" id="offcanvasScrollingLabel"><i class="bi bi-person-square fs-1"></i></h5>
                <form action="" method="post">
                    <h5 class="mt-3">Admin <span class="text-primary"><?php echo htmlspecialchars($_SESSION['firstname']) ?></span> </h5>

                    <!-- Display first name and last name in a concatenated form -->
                    <div class="fullname text-start mb-1 mt-3">
                        <label for="">Fullname</label>
                    </div>
                    <input type="text" disabled class="form-control mb-3" name="fullname"
                        placeholder="<?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?>">


                    <!-- Display email -->
                    <div class="email text-start mb-1">
                        <label for="">Email</label>
                    </div>
                    <input type="text" disabled class="form-control mb-3" name="fullname"
                        placeholder="<?php echo htmlspecialchars($_SESSION['email']) ?>">

                    <!-- Display phone number -->
                    <div class="phonenumber text-start mb-1">
                        <label for="">Phone Number</label>
                    </div>
                    <input type="text" disabled class="form-control mb-3" name="fullname"
                        placeholder="(+63)&nbsp;<?php echo htmlspecialchars($_SESSION['phonenumber']) ?>">

                    <!-- Display address -->
                    <div class="address text-start mb-1">
                        <label for="">Address</label>
                    </div>
                    <input type="text" disabled class="form-control mb-3" name="fullname"
                        placeholder="<?php echo htmlspecialchars($_SESSION['address']) ?>">


                    <div class="total-users text-center">
                        <p class="bg-success w-50 p-2 rounded-3 text-white">Total users: &nbsp;<?php echo htmlspecialchars($Gtotal_users) ?></p>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!--this is the Offcanvas left Ui-->
    <div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="staticBackdrop" aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <div class="d-flex">
                <img src="../assets/watson.png" alt="this image is not supported!" class="image-fluid" width="60">
                <p class="fst-italic text-md fs-5 text-black">Watson<i class="text-danger">Shop</i></p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <hr>
        <div class="offcanvas-body">
            <h5>Administrator Office</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active text-primary" aria-current="page" href="./dashboardadmin.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="./category.php">Add Products</a>

                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="./transaction.php">Oders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="#">Total Expenses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="./usersaccount.php">Users Account</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="#">Sellers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="#">Mailbox</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="#">Tables</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fc" href="#">Widgets</a>
                </li>
                <hr class="text-secondary">
                <div class="d-flex justify-content-between container">
                    <a href="login.php"> <button class="btn btn-danger">Logout</button></a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#emailchange">Update Address</button>
                </div>
            </ul>
        </div>
    </div>




    <?php include '../b-script/b-script.php'; ?>
</body>

</html>