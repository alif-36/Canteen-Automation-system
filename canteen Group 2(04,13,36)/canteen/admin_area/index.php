<?php
include('../includes/connect.php');
include('../commonfunc.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
     <!--bootstrap CSS Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->

    <link rel="stylesheet" href="../test.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!--bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</head>
<body>
<div class="container-fluid p-0">
  <!-- Top Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <img src="../Images/admin.jpg" alt="Admin" class="logo" style="width: 40px; height: 40px; border-radius: 50%;">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="#" class="nav-link">Welcome Guest</a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Manage Details Header -->
  <div class="bg-light d-flex justify-content-center align-items-center position-relative px-3" style="height: 60px;">
    <h3 class="m-0 text-center">Manage Details</h3>
    <a href="admin_out.php" class="btn btn-danger btn-sm position-absolute top-50 translate-middle-y me-3" style="right: 0;">Logout</a>
  </div>

  <!-- Admin Panel -->
  <div class="row">
    <div class="col-md-12 bg-secondary p-4 d-flex align-items-center gap-4">
      <!-- Admin Image and Label -->
      <div class="text-center">
        <img src="../Images/admin.jpg" alt="Admin" class="rounded-circle" style="width: 100px; height: 100px;">
        <p class="text-light mt-2">Admin</p>
      </div>

      <!-- Button Row with Closer Spacing -->
      <div class="flex-grow-1">
        <div class="d-flex flex-wrap gap-5 justify-content-center ">
          <a href="insert_food.php" class="btn btn-info text-light">Insert Products</a>
          <a href="index.php?view_product" class="btn btn-info text-light">View Products</a>
          <a href="index.php?list_order" class="btn btn-info text-light">All Orders</a>
          <a href="index.php?list_payment" class="btn btn-info text-light">All Payments</a>
          <a href="index.php?list_user" class="btn btn-info text-light">All Users</a>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="container my-3">
  <?php
  if(isset($_GET['view_product'])){
    include('view_product.php');
  }
  if(isset($_GET['edit_product'])){
    include('edit_product.php');
  }
  if(isset($_GET['delete_product'])){
    include('delete_product.php');
  }
  if(isset($_GET['list_order'])){
    include('list_order.php');
  }
  if(isset($_GET['list_payment'])){
    include('list_payment.php');
  }
  if(isset($_GET['list_user'])){
    include('list_user.php');
  }
  ?>
</div>

<!--bootstrap js Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

</body>
</html>