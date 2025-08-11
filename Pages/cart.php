<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'db_flower');

// Assuming the user is logged in, and their ID is stored in session
$user_id = $_SESSION['user_id'] ?? null; // Replace this with actual user session check

if (!$user_id) {
    // If user is not logged in, redirect to login page
    header('Location: login.php');
    exit();
}

// Check if the cart exists for this user
if (isset($_SESSION['cart'][$user_id]) && is_array($_SESSION['cart'][$user_id])) {
    // Fetch the products added to the cart
    $cart_items = $_SESSION['cart'][$user_id];
    $products = array(); // Declare array

    foreach ($cart_items as $id) {
        $select = "SELECT * FROM tbl_flower_info WHERE id=$id";
        $res = mysqli_query($con, $select);
        while ($row = mysqli_fetch_assoc($res)) {
            $products[] = $row;
        }
    }
} else {
    // If the cart is empty or doesn't exist
    echo "<h1>Your cart is empty!</h1>";
    exit();
}

// Check if the product ID is set in the URL to remove the product
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Search for the product ID in the cart
    if (($key = array_search($product_id, $_SESSION['cart'][$user_id])) !== false) {
        // If the product is found, remove it from the cart
        unset($_SESSION['cart'][$user_id][$key]);

        // Reindex the array after removal
        $_SESSION['cart'][$user_id] = array_values($_SESSION['cart'][$user_id]);

        // Redirect back to the cart page
        header("Location: cart.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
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
        h1 {
            color: #d2366e;
            text-align: center;
        }
        .cart-total {
            text-align: center;
            margin-top: 20px;
            font-size: 1.5em;
        }
    </style>
</head>
<body>
    <h1>Your Cart</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Photo</th>
            <th>Action</th>
        </tr>
        <?php
        $total = 0;
        foreach ($products as $product) {
            $total += $product['price'];
            ?>
            <tr>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo "₹" . $product['price']; ?></td>
                <td><img src="upload/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>"></td>
                <td><a href="cart.php?id=<?php echo $product['id']; ?>" style="color: #d2366e; text-decoration: none;">Remove</a></td>
            </tr>
            <?php
        }
        ?>
    </table>

    <div class="cart-total">
        <p>Total: ₹<?php echo $total; ?></p>
    </div>

    <div style="text-align: center; margin-top: 20px;">
    <form action="bill_detail.php" method="POST">
        <?php foreach ($products as $product): ?>
            <input type="hidden" name="products[]" value="<?php echo htmlspecialchars(json_encode($product)); ?>">
        <?php endforeach; ?>
        <input type="hidden" name="total" value="<?php echo $total; ?>">
        <button type="submit" style="background-color: #d2366e; color: white; text-decoration: none; padding: 10px 20px; font-size: 1.2em; border-radius: 5px;">Buy Flowers</button>
    </form>
</div>
</body>
</html>