<?php
if(isset($_GET['edit_profile'])){
    $user_session = $_SESSION['username'];
    $user_query = "SELECT * FROM `student` WHERE `Name`='$user_session'";
    $result = mysqli_query($con, $user_query);
    $row = mysqli_fetch_assoc($result);
    $user_id = $row['Student_ID'];
    $user_name = $row['Name'];
    $mobile = $row['mobile'];

   

} else if(isset($_GET['info'])){
    include('info.php');
} else {
    include('profile.php');
}


if(isset($_POST['update'])){
        $username = $_POST['username'];
        $mobile = $_POST['mobile'];
        
        $update_query = "UPDATE `student` SET `Name`='$username',`mobile`='$mobile' WHERE `Student_ID`='$user_id'";
        $result_update = mysqli_query($con, $update_query);
        
        if($result_update){
            echo "<script>alert('Profile updated successfully')</script>";
            echo "<script>window.open('user_logout.php','_self')</script>";
        } else {
            echo "<script>alert('Error updating profile')</script>";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
</head>
<body>
    <h3 class="text-center text-success mb-3">Edit Account</h3>
    <form action="" method="post" class="text-center">
        <div class="form-outline mb-3">
            <input type="text" name="username" class="form-control w-50 m-auto" id="username" value="<?php echo $user_name?>" placeholder="Enter your username" required>
        </div>
        <div class="form-outline mb-3">
            <input type="text" name="mobile" class="form-control w-50 m-auto" id="username"  value="<?php echo $mobile?>" placeholder="Enter your Mobile" required>
        </div>
        <input type="submit" class="btn btn-success mb-3" name="update" value="Update">
    </form>
    
</body>
</html>