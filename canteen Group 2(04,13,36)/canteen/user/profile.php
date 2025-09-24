<?php
include('../includes/connect.php');
include('../commonfunc.php');
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please login first.'); window.open('user_log.php', '_self');</script>";
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM `student` WHERE Name='$username'";
$result = mysqli_query($con, $query);
$user_data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      background-color: #343a40;
      padding-top: 30px;
    }

    .sidebar a {
      color: white;
      padding: 15px;
      display: block;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .profile-content {
      padding: 40px;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Canteen</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="../index.php"> <i class="fa-solid fa-house"></i> Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../food.php"><i class="fa-solid fa-bowl-food"></i> Foods</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../cart.php"><i class="fa-solid fa-cart-shopping"></i><?php cart_item();?>  Order</a>
        </li>
        <?php


        if(isset($_SESSION['username'])){
          echo "<li class='nav-item'><a class='nav-link active' href='profile.php'> ".$_SESSION['username']." </a></li>";
          
        }else{
          echo "<li class='nav-item'><a class='nav-link' href='#'> Welcome Guest </a></li>";
        }

        if(isset($_SESSION['username'])){
          echo "<li class='nav-item'>
          <a class='nav-link' href='user_logout.php'>Logout</a>
        </li>";
        }else{
          echo "<li class='nav-item'>
          <a class='nav-link' href='user_log.php'>Login</a>
        </li>";
        }
        
       ?>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-light" href="admin_login.html">Admin Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
        <ul class="text-center">
        <li><a href="profile.php?info">Profile</a></li>
        <li><a href="profile.php?edit_profile">Edit Profile</a></li>
        <li><a href="profile.php?my_order">My Orders</a></li>
        <li><a href="profile.php">Orders</a></li>
        
        <li><a href="logout.php" class="text-danger">Logout</a></li>
        </ul>
       
    </div>

    <!-- Profile content -->
    <div class="col-md-9 profile-content">
        <div class="cl-md-10">
        <?php
        get_order_details();
        if(isset($_GET['edit_profile'])){
          include('edit.php');
        }else if(isset($_GET['info'])){
          include('info.php');
        }else if(isset($_GET['my_order'])){
          include('user_order.php');
        }
        ?>
       </div>


      
    </div>
  </div>
</div>
</body>
</html>
