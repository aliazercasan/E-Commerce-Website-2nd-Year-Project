<?php
include 'db_query/createuser.php';

?>

<!--Html Structure-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="cssStyle/style.css">
    <title>Sign up</title>
</head>

<body class="bg py-3">
    <style>
        .bg {
            background: linear-gradient(to right, orange, pink);
            background-size: 200% 200%;
            animation: gradientAnimation 5s ease infinite;
        }

        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>

    <!--Login Box-->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="bg-white px-3 py-3 rounded-3">
            <!--The logo-->
            <div class="d-flex">
                <img src="assets/watson.png" alt="this image is not supported!" class="image-fluid" width="40">
                <p class="fst-italic text-md fs-6">Watson<i class="text-danger">Shop</i></p>
            </div>
            <h3 class="text-center mb-3">Sign Up</h3>
            <p class="text-center fs-6 fw-light">Start your journey on Watsons Shopp <br> Endless Choices, Unbeatable Prices.</p>

            <!--Form Create-->
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                <div class="required-div mb-2 mx-1">
                    <small style="color: red;">*Required all fields</small><br>
                </div>
                <div class="parent d-xs-block">
                    <!--Container firstname,lastname,middlename-->
                    <div class="parent mb-3">
                        <div class="firstname-lastname-middlename input-group">
                            <input type="text" placeholder="First Name" class="form-control" name="firstname" required>
                            <input type="text" placeholder="Last Name" class="form-control" name="lastname" required>
                            <input type="text" placeholder="Middle Name" class="form-control" name="middlename" required>
                        </div>
                    </div>


                    <!--Container email,phone-->
                    <div class="email-phone-password input-group">
                        <input type="email" placeholder="Email" class="form-control" name="email" required>
                        <input type="text" placeholder="(PH)+63" class="form-control" name="phonenumber" required>
                    </div>
                    <!--Container password-->
                    <div class="password-container mt-3">
                        <input type="password" placeholder="Password" class="form-control " name="password" required>
                        <label for="" style="font-size: 12px;" class="mx-2 text-danger fw-semibold">*Password must have a One special Chracter and One Capital Letter</label>
                    </div>

                    <!--Container address,age -->
                    <div class="parent my-3">
                        <div class="address-age d-flex">
                            <input type="text" placeholder="Age" class="form-control" name="age" required>
                            <input type="text" placeholder="Address" class="form-control" name="address" required>
                        </div>
                    </div>
                </div>
                <!--Container gender -->
                <div class="gender mx-1 fs-6 fw-light">
                    <label>
                        <input type="radio" name="gender" value="Male"> Male
                    </label>
                    <label class="mx-1">
                        <input type="radio" name="gender" value="Female"> Female
                    </label>
                    <label>
                        <input type="radio" name="gender" value="LGBTQ+"> LGBTQ+
                    </label>
                </div>
                <!--Button Login-->
                <div class="button-div d-flex justify-content-center align-items-center mt-3">
                    <button type="submit" class="btn btn-primary w-50 mb-2" name="create">Create</button>
                </div>
            </form>
            <!--Create Label-->
            <div class="link-to-create text-center mt-3">
                <p class="fs-6 fw-light">Have already an account?&nbsp;<a href="index.php">Log In</a></p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>