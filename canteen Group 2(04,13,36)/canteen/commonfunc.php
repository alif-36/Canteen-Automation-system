<?php
// connect

//include('includes/connect.php');

//get product
function getproduct(){
    global $con;
    $select_query="Select * from `food_item` order by rand()";
      $result_query=mysqli_query($con,$select_query);
      //$row=mysqli_fetch_assoc($result_query);
      //echo $row['Name'];
      while($row=mysqli_fetch_assoc($result_query)){
        $food_name=$row['Name'];
        $food_price=$row['Price'];
        $food_image=$row['Image'];
        $description=$row['description'];
        $food_id=$row['Food_ID'];
        echo " <div class='col-md-3 mb-4'>
      <div class='card'>
        <img src='./admin_area/product_image/$food_image' class='card-img-top' alt='$food_name'>
        <div class='card-body'>
          <h5 class='card-title'>$food_name</h5>
          <p class='card-text'>$description</p>
          <p class='card-text'><b>$food_price TK </b></p>
          <a href='food.php?add_to_cart=$food_id' class='btn btn-primary'>Add to cart</a>
        </div>
      </div>
    </div>";
      }
}


function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        // IP from shared internet
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // IP passed from proxy
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        // Default: direct IP address
        return $_SERVER['REMOTE_ADDR'];
    }
}



//cart function
function cart(){
    if (isset($_GET['add_to_cart'])) {
        global $con;
        $ip= getIPAddress();
        $get_product_id=$_GET['add_to_cart'];
        $select_query="Select * from `cart` where 
        ip_address='$ip' and Food_ID=$get_product_id";
        $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if ($num_of_rows>0) {
            echo "<script>alert('Ths Item is already present in cart')</script>";
            echo "<script>window.open('food.php','_self')</script>";
        }else {
            $insert_query=" insert into `cart` (Food_ID,ip_address,quantity) values($get_product_id,'$ip',0)";
            $result_query=mysqli_query($con,$insert_query);
            echo "<script>alert('Ths Item is added to cart')</script>";
            echo "<script>window.open('food.php','_self')</script>";
        }
    }

}

// function get cart item number
function cart_item(){
    if (isset($_GET['add_to_cart'])) {
        global $con;
        $ip= getIPAddress();
        $select_query="Select * from `cart` where 
        ip_address='$ip'";
        $result_query=mysqli_query($con,$select_query);
        $count_items=mysqli_num_rows($result_query);
        
        }else {
            global $con;
        $ip= getIPAddress();
        $select_query="Select * from `cart` where 
        ip_address='$ip'";
        $result_query=mysqli_query($con,$select_query);
        $count_items=mysqli_num_rows($result_query);
        }
     echo $count_items;
    }



// function total price
function total_price(){
    global $con;
    $ip= getIPAddress();
    $total=0;
    $cart_query="Select * from `cart` where ip_address='$ip'";
    $result_query=mysqli_query($con,$cart_query);
    while ($row=mysqli_fetch_array($result_query)) {
        $product_id=$row['Food_ID'];
        $select_p="Select * from `food_item` where Food_ID='$product_id'";
        $result_p=mysqli_query($con,$select_p);
        while ($row_p=mysqli_fetch_array($result_p)) {
            $product_price=array($row_p['Price']);
            $price=array_sum($product_price);
            $total+=$price;
        }
    }
    echo $total;
}


//get user order details
function get_order_details(){
    global $con;
    $user_name=$_SESSION['username'];
    $get_user="Select * from `student` where Name='$user_name'";
    $result_query=mysqli_query($con,$get_user);
    
    while ($row=mysqli_fetch_array($result_query)) {
        $user_id=$row['Student_ID'];
        if (!isset($_GET['edit_profile'])) { 
            if (!isset($_GET['my_order'])) {
               $get_order="Select * from `orders` where Student_ID='$user_id' AND status='pending'";
                $result_order=mysqli_query($con,$get_order);
               $row_count=mysqli_num_rows($result_order);
                if ($row_count>0) {
                    echo "<h3 class='text-center text-success'> You Have <span class='text-center text-danger'>$row_count</span> pending order</h3>
                    <p class='text-center'><a href='profile.php?my_order'> Details </a></p>";
                    
                }else{
                    echo "<h3 class='text-center text-danger'>No Order Yet</h3>";

                }

            }
        }
        
    }
}
?>