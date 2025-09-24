<?php
//code for delete_product.php
if(isset($_GET['delete_product'])) {
    $delete_id = $_GET['delete_product'];
    
    // Fetch the product image name from the database
    $get_image_query = "SELECT Image FROM `food_item` WHERE Food_ID = $delete_id";
    $result = mysqli_query($con, $get_image_query);
    $row = mysqli_fetch_assoc($result);
    $product_image = $row['Image'];

    // Delete the product from the database
    $delete_query = "DELETE FROM `food_item` WHERE Food_ID = $delete_id";
    
    if (mysqli_query($con, $delete_query)) {
        // Delete the product image from the server
        if (file_exists("./product_image/$product_image")) {
            unlink("./product_image/$product_image");
        }
        echo "<script>alert('Product deleted successfully!')</script>";
        echo "<script>window.open('index.php?view_product', '_self')</script>";
    } else {
        echo "<script>alert('Error deleting product!')</script>";
    }
}


?>