<h3 class="text-center text-success">All Payments</h3>
<!-- Table to display order details -->
 <table class="table table-bordered mt-5">
    <thead>

    <?php
    // Fetch order data from the database and display it here
        $get_payment = "SELECT * FROM `user_payment`";
        $result = mysqli_query($con, $get_payment);
        $row_count=mysqli_num_rows($result);
        

    if ($row_count==0) {
        echo "<h2 class='bg-danger text-cente mt-5'> NO payments Yet</h2>";
        
    }else {
        echo"<tr>
            <th>Order ID</th>
            <th>Payment_id</th>
            <th>Amount</th>
            <th>Invoice No.</th>
            <th>Date</th>
            <th>Payment Mode</th>
            <th>Delete</th>
            
        </tr>
    </thead>
    <tbody class='bg-secondary text-light'>";
        $number=0;
        while ($row_data=mysqli_fetch_assoc($result)) {
            $order_id=$row_data['order_id'];
            $pay_id=$row_data['payment_id'];
            $amount=$row_data['amount'];
            $invoice=$row_data['invoice_no'];
            $date=$row_data['date'];
            $pay_mode=$row_data['pay_mode'];
            //$status=$row_data['status'];
            $number++;
            echo"<tr>
            <td>$number</td>
            <td>$pay_id</td>
            <td>$amount</td>
            <td>$invoice</td>
            <td>$date</td>
            <td>$pay_mode</td>
            <td><a href='' class='btn '> <i class='fa-solid fa-trash'></i></a></td>
        </tr>";
        }
    }
    ?>
        
  