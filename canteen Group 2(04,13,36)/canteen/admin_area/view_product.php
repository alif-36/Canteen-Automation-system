<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="text-center text-success">All Products</h1>
    <table class="table table-bordered mt-5">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Title</th>
                <th>Product Image</th>
                <th>Product Price</th>
                <th>Total Sold</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody class="bg-secoondary text-dark">
            <?php
            // Fetch product data from the database and display it here
            $get_products = "SELECT * FROM `food_item`";
            $result = mysqli_query($con, $get_products);
            $number = 0;
            while($row = mysqli_fetch_assoc($result)){
                $product_id = $row['Food_ID'];
                $product_title = $row['Name'];
                $product_image = $row['Image'];
                $product_price = $row['Price'];
                //$total_sold = $row['total_sold'];
                $status = $row['status'];
                $total_sold = 0; // Initialize total_sold to 0
                $number++;
                ?>


                 <tr class='text-center'>
                        <td><?php echo $number;?></td>
                        <td><?php echo $product_title;?></td>
                        <td><img src='./product_image/<?php echo $product_image;?>'   style='width: 50px; height: 50px;'></td>
                        <td><?php echo $product_price;?></td>
                        <td> <?php
                        $get_sold = "SELECT * FROM `order_pending` WHERE product_id = $product_id";
                        $result_sold = mysqli_query($con, $get_sold);
                        $total_sold = mysqli_num_rows($result_sold);
                        echo $total_sold;
                        ?></td>
                        <td>$status</td>
                        <td><a href='index.php?edit_product=<?php echo $product_id ;?>' class='btn'> <i class='fa-solid fa-pen-to-square'></i></a></td>
                        <td><a href='index.php?delete_product=<?php echo $product_id ;?>' class='btn'> <i class='fa-solid fa-trash'></i></a></td>
                    </tr>
                <?php
            }
            ?>
           
       
    </tbody>
    </table>

    <div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><h4>Are you sure to delete this??</h4></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary">NO</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">YES</button>
      </div>
    </div>
  </div>
</div>
    
</body>
</html>