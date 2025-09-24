<?php
if(isset($_GET['edit_product'])) {
    $edit_id = $_GET['edit_product'];
    $get_data = "SELECT * FROM `food_item` WHERE Food_ID = $edit_id";
    $result = mysqli_query($con, $get_data);
    $row = mysqli_fetch_assoc($result);
    $product_title = $row['Name'];
    $product_desc = $row['description'];
    $product_image = $row['Image'];
    $product_price = $row['Price'];
}
?>


<div class="container mt-5">
    <h1 class="text-center">Edit Product</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3 m-auto mb-4">
            <label for="product_title" class="form-label">Product Title</label> 
            <input type="text" class="form-control" id="product_title" name="product_title" value="<?php echo $product_title; ?>" required>
        </div>
        <div class="mb-3 m-auto mb-4">
            <label for="Description" class="form-label">Product Description</label> 
            <input type="text" class="form-control" id="product_desc" name="product_desc" value="<?php echo $product_desc; ?>" required>
        </div>

        <div class="mb-3 m-auto mb-4">
            <label for="product_image" class="form-label">Product Image</label> 
            <div class="d-flex">
                 <input type="file" class="form-control" id="product_img" name="product_img" value="<?php echo $product_title; ?>" required>
                <img src="./product_image/<?php echo $product_image; ?>" alt="Product Image" class="img-fluid" style="width: 100px; height: 100px;">
            </div>
           
        </div>
        <div class="mb-3 m-auto mb-4">
            <label for="product_price" class="form-label">Product Price</label> 
            <input type="text" class="form-control" id="product_price" name="product_price" value="<?php echo $product_price; ?>" required>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary" name="update_product">Update Product</button>
        </div>

    </form>
</div>

<?php
if(isset($_POST['update_product'])) {
    $product_title = $_POST['product_title'];
    $product_desc = $_POST['product_desc'];
    $product_price = $_POST['product_price'];
    $product_image = $_FILES['product_img']['name'];
    $temp_image = $_FILES['product_img']['tmp_name'];

    // checkinf any field is empty or not 
    if(empty($product_title) || empty($product_desc) || empty($product_price) || empty($product_image)) {
        echo "<script>alert('Please fill all the fields!')</script>";
        exit();
    }else{

    move_uploaded_file($temp_image, "./product_image/$product_image");

    $update_query = "UPDATE `food_item` SET Name='$product_title', description='$product_desc', Image='$product_image', Price='$product_price' WHERE Food_ID=$edit_id";
    
    if (mysqli_query($con, $update_query)) {
        echo "<script>alert('Product updated successfully!')</script>";
        echo "<script>window.open('index.php?view_product', '_self')</script>";
    } else {
        echo "<script>alert('Error updating product. Please try again.')</script>";
    }}
}
?>