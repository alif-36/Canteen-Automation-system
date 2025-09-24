<h3 class="text-center text-success">All Orders</h3>
<!-- Table to display order details -->
 <table class="table table-bordered mt-5">
    <thead>

    <?php
    // Fetch order data from the database and display it here
        $get_orders = "SELECT * FROM `orders`";
        $result = mysqli_query($con, $get_orders);
        $row_count=mysqli_num_rows($result);
        

    if ($row_count==0) {
        echo "<h2 class='bg-danger text-cente mt-5'> NO orders Yet</h2>";
        
    }else {
        echo"<tr>
            <th>Order ID</th>
            <th>Sudent ID</th>
            <th>Amount</th>
            <th>Invoice No.</th>
            <th>Date</th>
            <th> Quantity</th>
            <th>Status</th>
            <th>Delete</th>
            
        </tr>
    </thead>
    <tbody class='bg-secondary text-light'>";
        $number=0;
        while ($row_data=mysqli_fetch_assoc($result)) {
            $order_id=$row_data['order_id'];
            $student_id=$row_data['Student_ID'];
            $amount=$row_data['amount'];
            $invoice=$row_data['invoice_no'];
            $date=$row_data['date'];
            $quantity=$row_data['total_producs'];
            $status=$row_data['status'];
            $number++;
            echo"<tr>
            <td>$number</td>
            <td>$student_id</td>
            <td>$amount</td>
            <td>$invoice</td>
            <td>$date</td>
            <td>$quantity</td>
            <td>$status</td>
            <td><a href='' class='btn '> <i class='fa-solid fa-trash'></i></a></td>
        </tr>";
        }
    }
    ?>
        
  