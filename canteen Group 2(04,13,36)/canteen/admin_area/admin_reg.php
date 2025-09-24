<?php include('../includes/connect.php');
include('../commonfunc.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!--bootstrap CSS Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->

    <link rel="stylesheet" href="../test.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!--bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->
</head>
<body>
    <div class="container-fluid m-3 text-center">
        <h2 class="text-center mb-5">Admin registration</h2>
        <div class="row d-flex justify-content-center align-tems-center">
            <div class="col-li-6 col-xi-5">
                <img src="../Images/adminreg" alt="Admin Registration" srcset=""class="img-fluid">
            </div>
            <div class="col-li-6 col-xi-5">
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" placeholder="Enter  User Name">
                    </div>
                     <div class="form-outline mb-4">
                        <label for="email" class="form-label">Number</label>
                        <input type="text" name="number" id="number" placeholder="Enter  number">
                    </div>
                     <div class="form-outline mb-4">
                        <label for="password" class="form-label">password</label>
                        <input type="text" name="password" id="password" placeholder="Enter  password">
                    </div>
                     <div class="form-outline mb-4">
                        <label for="cpassword" class="form-label">password</label>
                        <input type="text" name="cpassword" id="cpassword" placeholder="Confirm  password">
                    </div>
                    <div>
                        <input type="submit" class="bg-info btn py=2 px-3"value="Register" name="admin_registration">
                        <p class="small fw-bold mt-2 pt-1">Don't You have a account? <a href="admin_log.php" class="link-danger">Login</a></p>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>


<?php


if (isset($_POST['admin_registration'])) {
    $username = $_POST['username'];
    $ccpassword = $_POST['password'];
    $hash_password = password_hash($ccpassword, PASSWORD_DEFAULT);
    $number = $_POST['number'];
    $cpassword = $_POST['cpassword'];
    $ip = getIPAddress();


    // Check if passwords match
    if ($ccpassword !== $cpassword) {
        echo "<script>alert('Passwords do not match!')</script>";
        exit();
    }

    // check if id already exists
    $check_query = "SELECT * FROM `admin_table` WHERE admin_name='$username'";
    $result = mysqli_query($con, $check_query); 
    $count = mysqli_num_rows($result);
    if ($count > 0) {
        echo "<script>alert('This ID is already registered!')</script>";
        exit();
    }   


    // Optional: Hash password for security
    // $password = password_hash($password, PASSWORD_DEFAULT);

    // Construct query safely
    $insert_query = "
        INSERT INTO `admin_table` (admin_name,admin_pass,admin_phone) 
        VALUES ('$username', '$hash_password', '$number')
    ";

    $result_query =mysqli_query($con,$insert_query);

    if ($result_query) {
        echo "<script>alert('Registration successful!')</script>";
        echo "<script>window.open('admin_log.php', '_self')</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";
        //echo "<pre>$insert_query</pre>"; // Debug the actual query
    }

}?>