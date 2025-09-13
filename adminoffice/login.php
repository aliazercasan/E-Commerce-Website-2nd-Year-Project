<?php
include 'admin_query/loginadmin.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>Watson Shopp</title>
</head>

<body class="bg-admin">


    <!--Login Box-->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="bg-card px-5 py-3 rounded-3">
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">

                <!--The logo-->
                <div class="d-flex">
                    <img src="weblogo/watson.png" alt="this image is not supported!" class="image-fluid" width="40">
                    <p class="fst-italic text-md fs-6">Watson<i class="text-danger">Shop</i></p>
                </div>
                <h3 class="text-center mb-3">Log In</h3>
                <p class="text-center fs-6 fw-light">Welcome, our dear Admin! You can now track<br> your sales and monitor  your performance.</p>

                <!--Email Label-->
                <div class="email-container mb-2">
                    <label>Email</label><br>
                </div>
                <input type="email" placeholder="Enter Email" class="form-control" name="email" required><br>

                <!--Password Label-->
                <div class="password-container mb-2">
                    <label for="">Password</label><br>
                </div>
                <input type="password" placeholder="Enter Password" class="form-control" required name="password"><br>

                <!--Forgot Label-->
                <p class="text-end"><a href="forgotpassadmin.php">Forgot Password</a></p>

                <!--button login-->
                <button type="submit" class="btn btn-primary w-100 mb-2" name="login">Login</button>
            </form>
            <!--Create Label-->
            <div class="link-to-create text-center mt-3">
                <p class="fs-6 fw-light">Don't have an account?&nbsp;<a href="signupadmin.php">Sign up</a></p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>