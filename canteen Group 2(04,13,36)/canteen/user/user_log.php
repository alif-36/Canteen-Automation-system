<?php include('../includes/connect.php');
include('../commonfunc.php');
@session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REG</title>
    <!--bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container-fluid my-4">
        <h2 class="text-center">Student Login</h2>
        <div class="row d-flex justify-content-center align-items-center mt-5">
            <div class="col_lg-12 col-xl-6">
                <form action="" method="post">
                    <div class="form-outline mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your Name" autocomplete="off" required>
                    </div>
                    <div class="form-outline mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your Password" autocomplete="off" required>
                    </div>
                    <div class="mt-4">
                        <input type="submit" class="btn btn-primary" name="user_log" value="Login">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account?  <a href="user_reg.php" class="link-danger">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php

 if (isset($_POST['user_log'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the user exists in the database
    $query = "SELECT * FROM `student` WHERE name='$username'";
    $result = mysqli_query($con, $query);
    $row_count = mysqli_num_rows($result);
    $row_data= mysqli_fetch_array($result);
    $ip_address = getIPAddress(); // Get the user's IP address


    //cart item
    $select_cart = "SELECT * FROM `cart` WHERE ip_address='$ip_address'";
    $result_cart = mysqli_query($con, $select_cart);
    $row_count_cart = mysqli_num_rows($result_cart);

    if ($row_count > 0) {
        $_SESSION['username'] = $username;
        if(password_verify($password, $row_data['password'])){
            if($row_count==1 && $row_count_cart==0){
                $_SESSION['username'] = $username;
                echo "<script>alert('Login successful!');</script>";
                echo "<script>window.open('../index.php','_self');</script>";
            }else{
                $_SESSION['username'] = $username;
                echo "<script>alert('Login successful!');</script>";
                echo "<script>window.open('../cart.php','_self');</script>";
            }
        } else {
            echo "<script>alert('Invalid username or password.');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password.');</script>";
    }
}
?>