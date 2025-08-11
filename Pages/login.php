<?php
$con=mysqli_connect('localhost','root','','db_flower');
session_start();

if(isset($_POST['submit']))
{
    
    $email=$_POST['email'];
    $password=$_POST['password'];
    

    
        $query="select user_id from tbl_user_info where email='$email' and password='$password'";
        $result=mysqli_query($con,$query);

        if(mysqli_num_rows($result)>0)
        {
            $row=mysqli_fetch_assoc($result);
            $_SESSION['user_id']=$row['user_id'];
            header('location:add_to_cart.php');
            
        }
        else
        {
            echo "<script>alert('Invalid Username or Password')</script>";
        }
    
   
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Bliss - Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="login-container">
        <div class="login-card">
            <h2>Welcome Back to 🌸 Flower Bliss</h2>
            <p>Please login to continue</p>
            <form class="login-form" method="POST">
                <label for="email">Email ID</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password"  placeholder="Enter your password" required>
                <button type="submit" value="submit" name="submit">Login</button>
                
            </form>
            <p class="signup-link">Don't have an account? <a href="user_registration.php">Sign up</a></p>
        </div>
    </div>
</body>
</html>

