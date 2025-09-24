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
    <title>Canteen</title>
    <link rel="stylesheet" href="test.css"> 
    <!--bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<!-- Navbar-->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Canteen</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php"> <i class="fa-solid fa-house"></i> Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="food.php"><i class="fa-solid fa-bowl-food"></i> Foods</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><?php cart_item();?>  Order</a>
        </li>
        <?php


        if(isset($_SESSION['username'])){
          echo "<li class='nav-item'><a class='nav-link' href='user/profile.php'> Welcome".$_SESSION['username']." </a></li>";
          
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
  </div>


  <!-- second -->

<div class="hero-section d-flex flex-column justify-content-center align-items-center text-white text-center">
  <h1 class="display-3 fw-bold">Welcome to the Canteen</h1>
  <p class="lead">Delicious meals, fast service, happy students!</p>
  <a href="food.php" class="btn btn-danger btn-lg  mt-3">Order Now</a>
</div>



<!--bootstrap js Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>