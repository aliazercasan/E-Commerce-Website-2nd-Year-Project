<?php
include 'db_query/config.php';
if (isset($_POST['create']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form inputs
    $firstname =strtolower($_POST['firstname']);
    $lastname =strtolower($_POST['lastname']); 
    $middlename =strtolower($_POST['middlename']) ;
    $email = $_POST['email'];
    $password =$_POST['password'];
    $phonenumber = $_POST['phonenumber'];
    $age = $_POST['age'];
    $address =strtolower($_POST['address']);
    @$gender = strtolower($_POST['gender']);

    // Input validation for input box
    if (is_numeric($firstname) || is_numeric($lastname) || is_numeric($middlename) || is_numeric($address)) {
        echo  "<script>alert('This will be not a numeric!');</script>";
    } else if (empty($gender)) {
        echo  "<script>alert('Please enter your gender');</script>";
    } else if (strlen($password) < 6) {
        echo  "<script>alert('Password must be at least 6 characters long.');</script>";
    } else if (!preg_match('/[A-Z]/', $password) && !preg_match('/[\W]/', $password)) {
        echo  "<script>alert('Password must contain at least one uppercase letter and one special character.');</script>";
    } else if ($age > 100 || $age <= 0) {
        echo  "<script>alert('Invalid Age!');</script>";
    } else if (strlen($phonenumber) > 11) {
        echo  "<script>alert('Phone number must have only 11 numbers!');</script>";
    } else if (!is_numeric($phonenumber)) {
        echo  "<script>alert('Phone number must be a numeric!');</script>";
    } else {

        //this code prevent duplication in firsname,lastname,middlename
        $check_duplication_fullname = $conn->prepare("SELECT id FROM users WHERE firstname = ?");
        $check_duplication_fullname->bind_param("s", $firstname);
        //the code
        if (!$check_duplication_fullname->execute()) {
            $message = "Error executing query: " . $check_duplication_fullname->error;
        } else {

            // Get the result set from the prepared statement
            $result = $check_duplication_fullname->get_result();

            // Check if any rows were returned, meaning a user with the same fullname exists
            if ($result->num_rows > 0) {
                echo "<script>alert('Your Firstname already exists!');</script>";
            } else {
                //this code prevent duplication of phonenumber
                $check_duplication_phonenumber = $conn->prepare("SELECT id FROM users WHERE phonenumber = ? ");
                $check_duplication_phonenumber->bind_param("i", $phonenumber);

                if (!$check_duplication_phonenumber->execute()) {
                    $message = "Error executing query: " . $check_duplication_phonenumber->error;
                } else {
                    // Get the result set from the prepared statement
                    $result = $check_duplication_phonenumber->get_result();
                }
                if ($result->num_rows > 0) {
                    echo "<script>alert('Your Phone number already exists!');</script>";
                } else {

                    //this code prevent duplication of email
                    $check_duplication_email = $conn->prepare("SELECT id FROM users WHERE email = ? ");
                    $check_duplication_email->bind_param("s", $email);

                    //the code
                    if (!$check_duplication_email->execute()) {
                        $message = "Error executing query: " . $check_duplication_email->error;
                    } else {
                        // Get the result set from the prepared statement
                        $result = $check_duplication_email->get_result();
                        if ($result->num_rows > 0) {
                            echo "<script>alert('Your Email already exists!');</script>";
                        } else {

                            //role of the user
                            $role = "user";
                            $status = "active";

                            
                            // Hash the password
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                            // SQL query to insert user data
                            $sql = "INSERT INTO users (firstname,lastname,middlename,email,password,phonenumber,age,address,gender,role,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)";

                            // Prepare statement to prevent SQL injection
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("sssssiissss", $firstname, $lastname, $middlename, $email, $hashed_password, $phonenumber, $age, $address, $gender, $role,$status);

                            // Execute and check if insertion was successful
                            if ($stmt->execute()) {
                                echo "<script>alert('Account created successfully')</script>";
                            } else {
                                echo "Error: " . $sql . "<br>" . $conn->error;
                            }

                            // Close statement and connection
                            $stmt->close();
                            $conn->close();
                        }
                    }
                }
            }
        }
    }
}
