<?php include('../includes/connect.php');
include('../commonfunc.php');
@session_start();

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
        <h2 class="text-center mb-5 m-3">Admin Login</h2>
        <div class="row d-flex justify-content-center align-tems-center">
            <div class="col-li-6 col-xi-5">
                <img src="../Images/adminreg" alt="Admin Login" srcset=""class="img-fluid">
            </div>
            <div class="col-li-6 col-xi-5">
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" placeholder="Enter  User Name">
                    </div>
                     
                     <div class="form-outline mb-4">
                        <label for="password" class="form-label">password</label>
                        <input type="text" name="password" id="password" placeholder="Enter  password">
                    </div>
                    
                    <div>
                        <input type="submit" class="bg-info btn py=2 px-3"value="Login" name="admin_login">
                        <p class="small fw-bold mt-2 pt-1">Don't  have a account? <a href="admin_reg.php" class="link-danger">Register</a></p>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>



<?php

 if (isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the user exists in the database
    $query = "SELECT * FROM `admin_table` WHERE admin_name='$username'";
    $result = mysqli_query($con, $query);
    $row_count = mysqli_num_rows($result);
    $row_data= mysqli_fetch_array($result);
    $ip_address = getIPAddress(); // Get the user's IP address


    
    if ($row_count > 0) {
        $_SESSION['username'] = $username;
        if(password_verify($password, $row_data['admin_pass'])){
            if($row_count==1 && $row_count_cart==0){
                $_SESSION['username'] = $username;
                echo "<script>alert('Login successful!');</script>";
                echo "<script>window.open('index.php','_self');</script>";
            }else{
                $_SESSION['username'] = $username;
                echo "<script>alert('Login successful!');</script>";
                echo "<script>window.open('index.php','_self');</script>";
            }
        } else {
            echo "<script>alert('Invalid username or password.');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password.');</script>";
    }
}
?>