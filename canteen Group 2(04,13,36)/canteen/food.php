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
  <title>Foods - Canteen</title>
  <link rel="stylesheet" href="test.css"> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body style="background-color:rgb(245, 231, 231);">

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
          <a class="nav-link active" href="food.php"><i class="fa-solid fa-bowl-food"></i> Foods</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><?php cart_item();?>  Order</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Total :<?php total_price();?> </a>
        </li>
        <?php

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


<!-- Foods Page Content -->
<div class="container mt-5">
  <h1 class="text-center">Our Menu</h1>
  <p class="text-center text-muted">Choose from the variety of delicious options available!</p>
  
  <!-- Add food items here -->
</div>

<div class="container mt-4">
  <div class="row justify-content-center gy-4 gx-4">
     <!-- fetchng food --> 
      <?php
      getproduct();
      
      ?>

     <!-- Row end-->    
  </div>
   <!-- col end -->
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
