<?php
include 'db_query/forgotpassword_query.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>FaKe Shopp</title>
</head>

<body class="background">
  

    <!--Forgot Password Box-->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="bg-white px-5 py-3 rounded-3">
            <form action="" method="post">
                <!--The logo-->
                <div class="d-flex">
                    <img src="assets/watson.png" alt="this image is not supported!" class="image-fluid" width="40">
                    <p class="fst-italic text-md fs-6">Watson<i class="text-danger">Shop</i></p>
                </div>
                <h3 class="text-center mb-3">Forgot Password</h3>
                <p class="text-center fs-6 fw-light">We're glad to see you again! Log in to stay informed <br> about our product offerings.</p>

                <!--Email Label-->
                <div class="email-container mb-2">
                    <label>Email</label><br>
                </div>
                <input type="email" placeholder="Enter Email" class="form-control" name="email" required><br>

                <!--New Password Label-->
                <div class="password-container mb-2">
                    <label for="">New Password</label><br>
                </div>
                <input type="password" placeholder="New Password" class="form-control" required name="new-password">
                <label for="" style="font-size: 11px;" class="text-danger fw-semibold mb-2">*Password must have a One special Chracter and One Capital Letter</label>

                <!--Confirm Password Label-->
                <div class="password-container mb-2">
                    <label for="">Confirm Password</label><br>
                </div>
                <input type="password" placeholder="Confirm Password" class="form-control" required name="confirm-password"><br>


                <!--button login-->
                <button type="submit" class="btn btn-primary w-100 mb-2" name="forgot-btn">Confirm</button>
            </form>
            <!--Create Label-->
            <div class="link-to-create text-center mt-3">
                <p class="fs-6 fw-light">Have already an account?&nbsp;<a href="index.php">Log In</a></p>

            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>