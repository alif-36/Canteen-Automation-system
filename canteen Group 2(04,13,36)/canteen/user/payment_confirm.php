<?php
include('../includes/connect.php');
include('../commonfunc.php');
session_start();
if (isset($_GET['order_id'])) {
    $order_id=$_GET['order_id'];

    $select_data = "SELECT * FROM `orders` WHERE `order_id`='$order_id'";
    $result_data = mysqli_query($con, $select_data);
    $row_data = mysqli_fetch_assoc($result_data);
    $invoice = $row_data['invoice_no'];
    $amount = $row_data['amount'];
    $status = $row_data['status'];
    
}


if (isset($_POST['confirm_pay'])) {
    $invoice_nno = $_POST['invoice'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['Payment_mode'];

    $insert_query = "INSERT INTO `user_payment` (`invoice_no`, `amount`, `pay_mode`) VALUES ('$invoice_nno', '$amount', '$payment_mode')";
    $result = mysqli_query($con, $insert_query);
    if ($result) {
        echo "<script>alert('Payment has been successfully completed')</script>";
        echo "<script>window.open('profile.php','_self')</script>";
    }
    $update_query = "UPDATE `orders` SET `status`='complete' WHERE `invoice_no`='$invoice_nno'";
    $result_update = mysqli_query($con, $update_query);
}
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
<body class="bg-secondary">
    <h1 class="text-center text-light">Confirm Payment</h1>
    <div class="container my-5">
        <form action="" method="post">
            <div class="form-outline my-4 text-center w-50 m-auto">
                <input type="text" class="form-control w-50 m-auto" name="invoice" value="<?php
                echo $invoice ?>">
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <label for="" class="text-light">Amount</label>
                <input type="text" class="form-control w-50 m-auto" name="amount" value="<?php
                echo $amount ?>">
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <select name="Payment_mode" id="" class="form-select w-50 m-auto">
                    <option value="">Select Payment Mode</option>
                    <option value="">Bkash</option>
                    <option value="">Nagad</option>
                    <option value="">Card</option>
                    <option value="">Pay offline</option>
                </select>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                 <input type="submit" class="bg-info py-2 px-2 border-0" value="Confirm" name="confirm_pay">
            </div>
        </form>
    </div>
    
</body>
</html>