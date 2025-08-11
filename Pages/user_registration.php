<?php
$con=mysqli_connect('localhost','root','','db_flower');

if(isset($_POST['submit']))
{
    $name=$_POST['fullName'];
    $gender=$_POST['gender'];
    $phone_no=$_POST['phone'];
    $b_date=$_POST['birthdate'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $conform_password=$_POST['confirmPassword'];


    if($password === $conform_password)
    {
        $query="insert into tbl_user_info(full_name,gender,phone_no,b_date,email,password) values ('$name',' $gender','$phone_no','$b_date','$email','$password')";
        $result=mysqli_query($con,$query);

        if($result)
        {
            //echo "<script>alert('Data Inserted Successfully')</script>";
            header('location:login.php');
            exit;
        }
        else
        {
            echo "<script>alert('Data Not Inserted Successfully')</script>";
        }
    }
    else
    {
        echo "<script>alert('Enter Password Correctly')</script>";

    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Bliss - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fef9f9; /* Light pink background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }
        .login-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }
        .login-container h1 {
            color: #ff6f61; /* Coral color for title */
            font-size: 24px;
            margin-bottom: 10px;
        }
        .login-container h2 {
            color: #333333;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .login-button {
            width: 100%;
            padding: 10px;
            background: #ff6f61;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .login-button:hover {
            background: #e65a50;
        }
        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="login-container">
        <h1>Flower Bliss</h1>
        <h2>Registration</h2>
        <form method="POST">
            <div class="form-group">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
                <label for="birthdate">Birthdate:</label>
                <input type="date" id="birthdate" name="birthdate" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password" required>
            </div>
            <input type="submit" value="submit" name="submit" class="login-button">

        </form>
        <div class="footer">
            © 2024 Flower Bliss. All Rights Reserved.
        </div>
    </div>

</body>

</html>


