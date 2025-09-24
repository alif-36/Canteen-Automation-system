<?php include('../includes/connect.php');
include('../commonfunc.php');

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
        <h2 class="text-center">New user Registration</h2>
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col_lg-12 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-outline mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter yur Name" autocomplete="off" required>
                    </div>
                    <div class="form-outline mb-3">
                        <label for="id" class="form-label">Student ID</label>
                        <input type="text" class="form-control" id="id" name="id" placeholder="Enter your student id" autocomplete="off" required>
                    </div>
                    <div class="form-outline mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your Password" autocomplete="off" required>
                    </div>
                    <div class="form-outline mb-3">
                        <label for="cpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm your Password" autocomplete="off" required>
                    </div>
                    <div class="form-outline mb-3">
                        <label for="mobile" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="number" name="number" placeholder="Enter your Mobile Number" autocomplete="off" required>
                    </div>
                    <div class="mt-4">
                        <input type="submit" class="btn btn-primary" name="user_reg" value="Register">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account?  <a href="user_log.php" class="link-danger">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php


if (isset($_POST['user_reg'])) {
    $username = $_POST['username'];
    $id = $_POST['id'];
    $ccpassword = $_POST['password'];
    $hash_password = password_hash($ccpassword, PASSWORD_DEFAULT);
    $unumber = $_POST['number'];
    $cpassword = $_POST['cpassword'];
    $ip = getIPAddress();


    // Check if passwords match
    if ($ccpassword !== $cpassword) {
        echo "<script>alert('Passwords do not match!')</script>";
        exit();
    }

    // check if id already exists
    $check_query = "SELECT * FROM `student` WHERE Student_ID='$id'";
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
        INSERT INTO `student` (Student_ID,Name,password,mobile, user_ip) 
        VALUES ('$id', '$username', '$hash_password', '$unumber', '$ip')
    ";

    $result_query =mysqli_query($con,$insert_query);

    if ($result_query) {
        echo "<script>alert('Registration successful!')</script>";
        echo "<script>window.open('./user_log.php', '_self')</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";
        //echo "<pre>$insert_query</pre>"; // Debug the actual query
    }



    //checking cart item
    $select_cart="Select * from `cart` where ip_address='$ip'";
    $result_query=mysqli_query($con,$select_cart);
    $count_cart=mysqli_num_rows($result_query);
    if($count_cart>0){
        $_SESSION['username']=$username;
        echo "<script>alert('You have items in your cart')</script>";
        echo "<script>window.open('./checkout.php','_self')</script>";
    }else{
        $_SESSION['username']=$username;
        echo "<script>alert('You have no items in your cart')</script>";
        echo "<script>window.open('./user_log.php','_self')</script>";
    }
}
?>
