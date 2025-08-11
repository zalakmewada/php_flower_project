<?php
session_start();
$con=mysqli_connect('localhost','root','','db_flower');


// Assuming the user is logged in, and their ID is stored in session
$user_id = $_SESSION['user_id']; 

if (!$user_id) {
    // If user is not logged in, redirect to login page
    header('Location: login.php');
    exit();
}

// Ensure the cart session exists for the user
if (!isset($_SESSION['cart'][$user_id])) {
    $_SESSION['cart'][$user_id] = array(); // Initialize the cart as an empty array
}

// Check if the product is being added to the cart
if (isset($_GET['add_to_cart'])) {
    $product_id = $_GET['add_to_cart'];

    // Add product to the cart if not already there
    if (!in_array($product_id, $_SESSION['cart'][$user_id])) {
        $_SESSION['cart'][$user_id][] = $product_id;
    }

    // Redirect to the cart page
    header('Location: cart.php');
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
    <style>
        body {
            background-color: #f7c6d7; /* Baby Pink Background */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        td, th {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #d2366e; /* Dark Pink */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2d0e3; /* Light Pink */
        }
        tr:hover {
            background-color: #f7a8d8; /* Lighter Pink on hover */
        }
        td {
            background-color: #fff;
        }
        img {
            width: 100px;
            height: auto;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            background-color: #d2366e;
            color: white;
            padding: 10px;
        }
        h1 {
            color: #d2366e;
            text-align: center;
        }
        .cart-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            background-color: #d2366e;
            color: white;
            padding: 10px;
            font-size: 1.2em;
            text-decoration: none;
            border-radius: 5px;
        }
        .cart-link:hover {
            background-color: #b52d5a;
        }
    </style>
</head>
<body>
    <h1>Flower Shop - View Products</h1>
    <form>
        <table>
            <tr>
                <th colspan="4" class="header">View Product</th>
            </tr>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
            <?php
            // Fetch all products from the database
            $q = "SELECT * FROM tbl_flower_info";
            $res = mysqli_query($con, $q);
            $record = mysqli_num_rows($res);

            if ($record > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo "₹" . $row['price']; ?></td>
                        <td><img src="<?php echo 'upload/' . $row['image']; ?>" alt="<?php echo $row['name']; ?>"></td>
                        <td>
                            <a href="?add_to_cart=<?php echo $row['id']; ?>" style="color: #d2366e; text-decoration: none; font-weight: bold;">Add to Cart</a>
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </table>
    </form>
    <a href="cart.php" class="cart-link">Go to Cart</a>
</body>
</html>
