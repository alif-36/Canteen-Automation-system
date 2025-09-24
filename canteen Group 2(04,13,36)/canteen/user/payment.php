<?php include('../includes/connect.php');
include('../commonfunc.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <!--bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />



</head>
<style>
    body {
        background-color:rgb(18, 112, 73);
    }
    img{
        width: 100%;
        

    }
</style>
<body>
    <!--php code to access user id-->
    <?php
        $userip=getIPAddress();
        $user_query = "SELECT * FROM `student` WHERE `user_ip`='$userip'";
        $result = mysqli_query($con, $user_query);
        $row = mysqli_fetch_assoc($result);
        $user_id = $row['Student_ID'];
        
    ?>
    <div class="container mt-3">
        <h1 class="text-center text-danger">Payment Method</h1>
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-6 mt-3">
                <a href="#"> <img src="../Images/paymeent.jpg" alt="" srcset=""></a>
            </div>
            <div class="col-md-6 mt-3">
                <h1 class="text-center"><a href="order.php?student_id=<?php echo $user_id; ?>"> Payment Offline</a></h1>
            </div>
            
        </div>
    </div>
    
</body>
</html>