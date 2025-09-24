<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food add</title>

     <!--bootstrap CSS Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!--front awesome link-->

    <link rel="stylesheet" href="../test.css">
</head>
<body class="bg-dark">
    <div class="container mt-3" >
        <h1 class="text-center"  style="color:White;" >Insert Food</h1>

        <form action="" method="post"enctype="multipart/form-data">
            <div class="form-outline mb-4 m-auto w-50"  >
                <label for="product_title" class="form-label" style="color:White;">Product Name</label>
                <input type="text" name="product_title" id="product_title" class="form-control"  placeholder="Enter Product Name" autocomplete="off" required>
            </div>


            <!--description-->
            <div class="form-outline mb-4 m-auto w-50"  >
                <label for="description" class="form-label" style="color:White;">Product Descrpton</label>
                <input type="text" name="description" id="description" class="form-control"  placeholder="Enter Product description" autocomplete="off" required>
            </div>

            <!--Image--> 
            <div class="form-outline mb-4 m-auto w-50"  >
                <label for="image" class="form-label" style="color:White;">Product Image</label>
                <input type="file" name="image" id="image" class="form-control"  placeholder="Enter Product description" autocomplete="off" required>
            </div>

            <!--Price-->
            <div class="form-outline mb-4 m-auto w-50"  >
                <label for="price" class="form-label" style="color:White;">Product Price</label>
                <input type="text" name="price" id="price" class="form-control"  placeholder="Enter Product Price" autocomplete="off" required>
            </div>

            <!--Price-->
            <div class="form-outline mb-4 m-auto w-50"  >
              <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3" value="Insert Product" style="color:Black;">  
            </div>
        </form>
    </div>

</body>
</html>


<?php
include('../includes/connect.php');
if (isset($_POST['insert_product'])) {
    $name = $_POST['product_title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $status= 'true';
    $image = $_FILES['image']['name'];


    $tmp_image = $_FILES['image']['tmp_name'];


    if ($name == '' or $description == '' or $price == '' or $image == '') {
        echo "<script>alert('Please fill all the fields')</script>";
        exit();
    }else {
        move_uploaded_file($tmp_image, "./product_image/$image");

        $insert_query = "insert into `food_item` (Name,description,Image,Price,date,status) VALUES ('$name', '$description', '$image', '$price','NOW()', '$status')";
        $result_query = mysqli_query($con, $insert_query);
        if ($result_query) {
            echo "<script>alert('Product inserted successfully')</script>";
        } else {
            echo "<script>alert('Error inserting product')</script>";
        }
    }
}
?>