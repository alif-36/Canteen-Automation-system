<?php
include('includes/connect.php');
include('commonfunc.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Cart Details</title>
  <link rel="stylesheet" href="test.css"> 
  <style>
     .cart_img{
    width: 50px;
    height: 50px;
    object-fit: contain;
    
 }
  </style>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<!-- Navbar (same as your index.html) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Canteen</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php"><i class="fa-solid fa-house"></i> Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="food.php"><i class="fa-solid fa-bowl-food"></i> Foods</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><?php cart_item();?>  Order</a>
        </li>
        <?php


        if(isset($_SESSION['username'])){
          echo "<li class='nav-item'><a class='nav-link' href='./user/profile.php'> ".$_SESSION['username']." </a></li>";
          
        }else{
          echo "<li class='nav-item'><a class='nav-link' href='#'> Welcome Guest </a></li>";
        }

        if(isset($_SESSION['username'])){
          echo "<li class='nav-item'>
          <a class='nav-link' href='./user/user_logout.php'>Logout</a>
        </li>";
        }else{
          echo "<li class='nav-item'>
          <a class='nav-link' href='./user/user_log.php'>Login</a>
        </li>";
        }
        
       ?>
        
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-light" href="./admin_area/admin_log.php">Admin Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- calling cart-->
 <?php
 cart();
 ?>


<!-- Cart Page Content -->
<div class="container mt-5">
  <h1 class="text-center">Your Cart</h1>
  <p class="text-center text-muted">Review your selected items before checkout.</p>
  <form method="post" action="">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Product Name</th>
        <th>Product Image</th>
        <th>Price</th>
        <th>Quantity</th>
        <th colspan="2">Action</th>
        
      </tr>
    </thead>
    <tbody>


    
    <?php
    global $con;
    $ip= getIPAddress();
    $total=0;
    $cart_query="Select * from cart where ip_address='$ip'";
    $result_query=mysqli_query($con,$cart_query);
    $count=mysqli_num_rows($result_query);
    if ($count>0) {
        
    
    while ($row=mysqli_fetch_array($result_query)) {
        $product_id=$row['Food_ID'];
        $select_p="Select * from food_item where Food_ID='$product_id'";
        $result_p=mysqli_query($con,$select_p);
        while ($row_p=mysqli_fetch_array($result_p)) {
            $product_price=array($row_p['Price']);
            $price_table=$row_p['Price'];
            $product_title=$row_p['Name'];
            $product_image=$row_p['Image'];
            $price=array_sum($product_price);
            $total+=$price;
        
         ?>
      <tr data-id="<?php echo $product_id; ?>">
        <td><?php echo $product_title ?></td>
        <td><img src="admin_area/product_image/<?php  echo $product_image ?>" alt="" class="cart_img"></td>
        <td class="price"><?php echo $price_table ?></td>
        <td><input type="text" name="qty" class="form-input "  ></td>
        <?php
        $ip= getIPAddress();
        if (isset($_POST['update_cart'])) {
            $qty = $_POST['qty']; // Get the quantity for this product
            $update_query = "update `cart` set quantity='$qty' where ip_address='$ip'";
            $result_q=mysqli_query($con,$update_query);
            $total=$total*$qty;
        }
        ?>
        <td>
        <input type="submit" value="Update" class="btn btn-success btn-sm update-btn" name="update_cart">
        </td>
        <td>
        <button type="submit" name="remove" value="<?php echo $product_id; ?>" class="btn btn-danger btn-sm">Remove</button>
        </td>
        
      </tr>
      <?php
      }
    }
    echo "<tr><td colspan='5' class='text-right'></td>
    <td>Total: $total</td>
    </tr>";
  }
    else {
        echo"<h1 class='text-center text-danger'>Cart is Empty !!!</h1>";
    }?>
    </form>
    <!--remove cart-->
    <?php
    function remove_cart(){
        global $con;
        if (isset($_POST['remove'])) {
            $product_id = intval($_POST['remove']);
            $delete_q="Delete  from `cart` where Food_ID=$product_id";
            $run=mysqli_query($con,$delete_q);
            if ($run) {
                echo "<script>window.open('cart.php','_self')</script>";
            }
        }
    }
    echo $remove_item= remove_cart();
    ?>





    
    </tbody>
  </table>




  <div class="text-center">
    <?php
    $ip= getIPAddress();
    $total=0;
    $cart_query="Select * from cart where ip_address='$ip'";
    $result_query=mysqli_query($con,$cart_query);
    $count=mysqli_num_rows($result_query);
    if ($count>0) {
        echo "<a href='food.php' class='btn btn-primary'>Continue Shopping</a>
               <a href='./user/checkout.php' class='btn btn-success'>Checkout</a>";
    }else {
    echo "<a href='food.php' class='btn btn-primary'>Continue Shopping</a>";
    }
    ?>
    
  </div>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



