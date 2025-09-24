<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
</head>
<body>
    <?php
    $username = $_SESSION['username'];
    $user_query = "SELECT * FROM `student` WHERE `Name`='$username'";
    $result = mysqli_query($con, $user_query);
    $row = mysqli_fetch_assoc($result);
    $user_id = $row['Student_ID'];
    ?>
    <h3 class="text-center"> All Orders</h3>
    <table class="table table-bordered mt-5">
        <thead class="bg-info">
        <tr>
            <th>Sl NO.</th>
            <th>Amount</th>
            <th>Total quantity</th>
            <th>Invoice number</th>
            <th>Date</th>
            <th>Complete/Incomplete</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody class="bg-secondary text-light">
            <?php
            $get_orders = "SELECT * FROM `orders` WHERE `Student_ID`='$user_id'";
            $result_orders = mysqli_query($con, $get_orders);   
            $number=1;
            while($row_orders = mysqli_fetch_assoc($result_orders)){
                $order_id = $row_orders['order_id'];
                $amount = $row_orders['amount'];
                $quantity = $row_orders['total_producs'];
                $invoice_number = $row_orders['invoice_no'];
                $date = $row_orders['date'];
                $status = $row_orders['status'];

                if($status == 'pending'){
                    $status = 'Incomplete';
                } else {
                    $status = 'Complete';
                }

                echo "<tr>
                    <td>$number</td>
                    <td>$amount</td>
                    <td>$quantity</td>
                    <td>$invoice_number</td>
                    <td>$date</td>
                    <td>$status</td>";
                
                    ?>
                    <?php
                    if($status == 'Incomplete'){
                        echo "<td><a href='payment_confirm.php?order_id=$order_id' class='btn btn-danger'>Pay</a></td>";
                    } else {
                        echo "<td>Paid</td></tr>";
                    }
                      
                $number++;
            }
            
            ?>
           
        </tbody>

    </table>
</body>
</html>