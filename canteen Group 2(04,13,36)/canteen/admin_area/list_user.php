<h3 class="text-center text-success">All Users</h3>
<!-- Table to display order details -->
 <table class="table table-bordered mt-5">
    <thead>

    <?php
    // Fetch order data from the database and display it here
        $get_payment = "SELECT * FROM `student`";
        $result = mysqli_query($con, $get_payment);
        $row_count=mysqli_num_rows($result);
        

    if ($row_count==0) {
        echo "<h2 class='bg-danger text-cente mt-5'> NO payments Yet</h2>";
        
    }else {
        echo"<tr>
            <th>Sl No.</th>
            <th>Name</th>
            <th>Student ID</th>
            <th>Phone NUmber</th>
            <th>Delete</th>
            
        </tr>
    </thead>
    <tbody class='bg-secondary text-light'>";
        $number=0;
        while ($row_data=mysqli_fetch_assoc($result)) {
            $student_id=$row_data['Student_ID'];
            $Name=$row_data['Name'];
            $mobile=$row_data['mobile'];
            
            //$status=$row_data['status'];
            $number++;
            echo"<tr>
            <td>$number</td>
            <td>$Name</td>
            <td>$student_id</td>
            <td>$mobile</td>
            <td><a href='' class='btn '> <i class='fa-solid fa-trash'></i></a></td>
        </tr>";
        }
    }
    ?>
        
  