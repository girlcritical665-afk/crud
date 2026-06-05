<?php 
include("connection.php");  

// GET se id fetch karo
if(isset($_GET['id'])){
    $id = intval($_GET['id']);  // safety ke liye intval use kiya
}else{
    echo "ID missing!";
    exit;
}

// Database se record fetch karo
$query = "SELECT * FROM form WHERE id='$id'";
$data = mysqli_query($conn, $query);
$result = mysqli_fetch_assoc($data);

if(!$result){
    echo "Record not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" type="text/css" href="styles.css">
<title>PHP CRUD Operations</title>
</head>

<body>

<div class="container">
<form action="" method="POST">

<div class="title">
Update Student Details 
</div>

<div class="form">

<div class="input_field">
<label>First Name</label>
<input type="text" class="input" value="<?php echo $result['fname']; ?>" name="fname" required>
</div>

<div class="input_field">
<label>Last Name</label>
<input type="text" class="input" value="<?php echo $result['lname']; ?>" name="lname" required>
</div>

<div class="input_field">
<label>Password</label>
<input type="password" class="input" value="<?php echo $result['password']; ?>" name="password" required>
</div>

<div class="input_field">
<label>Confirm Password</label>
<input type="password" class="input" value="<?php echo $result['conpassword']; ?>" name="conpassword" required>
</div>

<div class="input_field">
<label>Gender</label>
<div class="custom_select">
<select class="selectbox" name="gender" required>
<option value="">Select</option>
<option value="male" <?php if($result['gender']=='male') echo "selected"; ?>>Male</option>
<option value="female" <?php if($result['gender']=='female') echo "selected"; ?>>Female</option>
</select>
</div>
</div>

<div class="input_field">
<label>Email Address</label>
<input type="text" class="input" value="<?php echo $result['email']; ?>" name="email" required>
</div>

<div class="input_field">
<label>Phone Number</label>
<input type="text" class="input" value="<?php echo $result['phone']; ?>" name="phone" required>
</div>

<div class="input_field">
<label>Address</label>
<textarea class="textarea" name="address" required><?php echo $result['address']; ?></textarea>
</div>

<!-- Hidden field to pass ID -->
<input type="hidden" name="id" value="<?php echo $result['id']; ?>">

<div class="input_field terms">
<label class="check">
<input type="checkbox" required>
<span class="checkmark"></span>
</label>
<p>Agree to terms and conditions</p>
</div>

<div class="input_field">
<input type="submit" value="Update" class="btn" name="update">
</div>

</div>
</form>
</div>

</body>
</html>

<?php

if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $password = $_POST['password'];
    $conpassword = $_POST['conpassword'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if($password != $conpassword){
        echo "<script>alert('Password does not match!');</script>";
    } else {
        $query = "UPDATE form SET 
                    fname='$fname',
                    lname='$lname',
                    password='$password',
                    conpassword='$conpassword',
                    gender='$gender',
                    email='$email',
                    phone='$phone',
                    address='$address'
                  WHERE id='$id'";
        
        $query = "UPDATE form set fname='$fname',lname='$lname',password='$password',conpassword='$conpassword',gender='$gender',email='$email',phone='$phone',address='$address' WHERE id='$id'";

        $data = mysqli_query($conn, $query);

        if($data){
            echo "<script>alert('Data Updated')</script>";
           ?>

            <meta http-equiv="refresh" content="0; http://localhost/crud/display.php" />

            <?php
    
        } else {
            echo "Failed to Updated";
        }
    }
}

?>