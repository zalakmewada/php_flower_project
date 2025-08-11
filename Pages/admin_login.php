<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
           
        </div>
</div>

</body>
</html>

<?php
$con=mysqli_connect('localhost','root','','db_flower');


if(isset($_POST['submit']))
{
    
    $email=$_POST['email'];
    $password=$_POST['password'];
    

    
        $query="select * from tbl_admin_info where email='$email' and password='$password'";
        $result=mysqli_query($con,$query);

        if(mysqli_num_rows($result)>0)
        {
            
            header('location:admin_insert_update.php');
            
        }
        else
        {
            echo "<script>alert('Invalid Username or Password')</script>";
        }
    
   
}


?>