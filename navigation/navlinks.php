<?php
session_start();
include 'db_query/changeaddress.php';
include './B-icon&scripts/icon_script.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
    .nav-links {
        text-decoration: none;
        font-size: 15px;
        color: black;
    }

    .nav-links:hover {
        transition: ease-in 0.1s;
        color: blue;
        text-decoration: underline;
    }

    .person-icon {
        margin-top: -7px;
        margin-left: 5px;
    }

    .background {
        background: linear-gradient(to right, orange, pink);

    }
</style>


<body>

    <!--This structure is for navbar-->
    <nav class="navbar fixed-top navbar-expand-lg bg-dark py-3 ` background">
        <div class="container">
            <img src="assets/watson.png" alt="this image is not supported!" class="image-fluid" width="60">
            <p class="fst-italic text-md fs-5 text-black">Watson<i class="text-danger">Shop</i></p>

            <!--This structure is for collapse button-->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <?php
            // search bar user query
            if (isset($_GET['usersearch'])) {
                $search_query = strtolower(trim($_GET['usersearch']));
                $remove_center_space = str_replace(' ', '', $search_query);

                // Define an associative array with the search keywords and corresponding category links
                $categories = [
                    'womenapparel' => './category/womenApparel.php',
                    'womenbag'  =>  './category/womenbag.php',
                    'dashboard' => './dashboardadmin.php',
                    'gadgets'  =>  './category/Electronicgadgets.php',
                    'menapparel'  =>  './category/menApparel.php',
                    'menbag'  =>  './category/menbag.php',
                    'toys'  =>  './category/toy.php',
                    'games'  =>  './category/toy.php',
                    'toy'  =>  './category/toy.php',

                ];

                // Check if the search query matches any category
                if (array_key_exists($remove_center_space, $categories)) {
                    // Redirect to the matching category page
                    header("Location: " . $categories[$remove_center_space]);
                    exit(); // Ensure no further code is executed after redirection
                } else {
                    // If no match is found, display an error or redirect to a default page
                    echo "<script>alert('That link does not exist: " . htmlspecialchars($search_query) . "')</script>";
                }
            }
            ?>
            <!--search bar user -->
            <div class="searchbar mx-5 w-100">
                <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
                    <input type="text" placeholder="Seach Category..." class="w-100 px-3 form-control" name="usersearch">
                </form>
            </div>
            <!--This structure is for nav links-->
            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item"></li>
                    <a href="./dashboard.php" class="nav-link nav-links text-center">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a href="recipient.php" class="nav-link nav-links text-center">Recipient</a>
                    </li>

                    <li class="nav-item"></li>
                    <a class="nav-link nav-links text-center" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Deactivate
                    </a>
                    </li>
                    <li class="nav-item text-end lh-1 person-icon">
                        <button class="fs-2 mt-2 bg-transparent border-0 ms-2" data-bs-toggle="offcanvas" data-bs-target="#profilemodal" aria-controls="offcanvasScrolling">
                            <i class="bi bi-person-circle text-primary"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">

        <!-- Deactivate Query -->
        <?php include './db_query/deactivate_query.php' ?>

        <!-- Deactivate modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Deactivate Account</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to deactivate your account?
                    </div>
                    <form action="" method="post">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <!-- Button should be type="submit" to work with the form -->
                            <button type="submit" class="btn btn-danger" name="deactivate">Deactivate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <!--Side offcanvas-->
    <div class="offcanvas offcanvas-start" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="profilemodal" aria-labelledby="offcanvasScrollingLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body text-center">
            <div class="form-group card pb-4 px-3 ">
                <h5 class="offcanvas-title " id="offcanvasScrollingLabel"><i class="bi bi-person fs-1 text-primary"></i></h5>
                <h5>I'am <span class="text-warning"><?php echo htmlspecialchars($_SESSION['firstname']) ?></span> </h5>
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

                <!-- Buttons -->

                <div class="d-flex justify-content-between container">
                    <a href="./index.php"> <button class="btn btn-danger">Logout</button></a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#emailchange">Update Address</button>
                </div>
            </div>
        </div>
    </div>


    <!--modal change email-->

    <div class="modal fade" tabindex="1" role="dialog" id="emailchange">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <!--Modal Header-->
                <div class="modal-header">
                    <h5 class="modal-title">Change Address</h5>
                </div>
                <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">

                    <!--Modal Body-->
                    <div class="modal-body">
                        <!--Change address container-->
                        <div class="form-group">
                            <input type="text" class="form-control" name="newaddress" id="newaddress" required placeholder="<?php echo htmlspecialchars($_SESSION['address']) ?>">
                        </div>
                    </div>

                    <!--Modal button-->
                    <div class="modal-footer">
                        <button type="submit" name="newaddress-btn" id="newaddress-btn" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>