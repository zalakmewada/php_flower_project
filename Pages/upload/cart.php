<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'flower_Shop');

// Handle removing an item from the cart
if (isset($_GET['remove_from_cart'])) {
    $remove_id = $_GET['remove_from_cart'];
    $key = array_search($remove_id, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
    }
}

// Fetch products from the cart
$cart_items = [];
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_ids = implode(",", $_SESSION['cart']);
    $select = "SELECT * FROM products WHERE id IN ($cart_ids)";
    $res = mysqli_query($con, $select);

    while ($row = mysqli_fetch_assoc($res)) {
        $cart_items[] = $row;
    }
}

// Calculate total price
$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <style>
        body {
            background-color: #f7c6d7;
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
            background-color: #d2366e;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2d0e3;
        }

        tr:hover {
            background-color: #f7a8d8;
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

        .total-price {
            font-size: 1.2em;
            color: #d2366e;
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Your Shopping Cart</h1>

    <form>
        <table>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>

            <?php
            if (!empty($cart_items)) {
                foreach ($cart_items as $item) {
                    ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo "₹" . $item['price']; ?></td>
                        <td><img src="<?php echo 'upload/' . $item['photo']; ?>" alt="<?php echo $item['name']; ?>"></td>
                        <td>
                            <a href="?remove_from_cart=<?php echo $item['id']; ?>" style="color: #d2366e; text-decoration: none; font-weight: bold;">Remove</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='4'>Your cart is empty!</td></tr>";
            }
            ?>
        </table>
    </form>

    <?php if (!empty($cart_items)) { ?>
        <div class="total-price">
            Total Price: ₹<?php echo $total_price; ?>
        </div>
        <div class="total-price">
            <a href="checkout.php" style="color: #d2366e; font-weight: bold;">Proceed to Checkout</a>
        </div>
    <?php } ?>

</body>
</html>
