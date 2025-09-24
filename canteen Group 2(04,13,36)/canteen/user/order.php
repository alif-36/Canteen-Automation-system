<?php include('../includes/connect.php');
include('../commonfunc.php');

if(isset($_GET['student_id'])){
    $user_id=$_GET['student_id'];
  }

//getting total items and total price of all items
$total_price=0;
$total_item=0;
$user_ip=getIPAddress();
$cart_query="SELECT * FROM `cart` WHERE `ip_address`='$user_ip'";
$result=mysqli_query($con,$cart_query);
$invoice_number=mt_rand();
$status='pending';
$count=mysqli_num_rows($result);
 //remoove if codw is not working
    while($row=mysqli_fetch_array($result)){
        $item_id=$row['Food_ID'];
        $select_query="SELECT * FROM `food_item` WHERE `Food_ID`='$item_id'";
        $result_query=mysqli_query($con,$select_query);
        while($row_query=mysqli_fetch_array($result_query)){
            $food_price=array($row_query['Price']);
            $food_price_sum=array_sum($food_price);
            $total_price+=$food_price_sum;
            $total_item+=$row['quantity'];
        }
    }

//getting quantity of food
$get_cart="SELECT * FROM `cart`";
$result_cart=mysqli_query($con,$get_cart);
$get_cart_row=mysqli_fetch_array($result_cart);
$quantity=$get_cart_row['quantity'];
if($quantity==0){
    $quantity=1;
    $sub_total=$total_price;
}else{
    $quantity=$quantity;
    $sub_total=$total_price*$quantity;
}


$insert_orders="INSERT INTO `orders`(`Student_ID`, `amount`, `total_producs`, `date`, `status`, `invoice_no`) VALUES ('$user_id','$total_price','$count',NOW(),'$status','$invoice_number')";
$result_query=mysqli_query($con,$insert_orders);
if($result_query){
    echo "<script>alert('Order has been successfully placed')</script>";
    echo "<script>window.open('profile.php','_self')</script>";

//order pending
$insert_porders="INSERT INTO `order_pending`(`Student_ID`,`product_id`, `quantity`,`status`, `invoice_no`) VALUES ('$user_id','$item_id','$count','$status','$invoice_number')";
$result_pending=mysqli_query($con,$insert_porders);


//removing cart items after placing order
$delete_cart="DELETE FROM `cart` WHERE `ip_address`='$user_ip'";
$result_delete=mysqli_query($con,$delete_cart);
}
?>