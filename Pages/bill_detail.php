<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'db_flower');

// Check if cart exists in session
$user_id = $_SESSION['user_id']; 
if (!$user_id) {
    header('Location: login.php');
    exit();
}

$products = $_SESSION['cart'][$user_id] ?? [];
if (empty($products)) {
    echo "<h1>Your cart is empty!</h1>";
    exit();
}

// Fetch product details from the database
$cart_items = [];
$total_price = 0;
foreach ($products as $id) {
    $select = "SELECT * FROM tbl_flower_info WHERE id=$id";
    $res = mysqli_query($con, $select);
    while ($row = mysqli_fetch_assoc($res)) {
        $cart_items[] = $row;
        $total_price += $row['price'];
    }
}

// Handle order confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fullName'], $_POST['address'])) {
    // Retrieve user input
    $fullName = mysqli_real_escape_string($con, $_POST['fullName']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $pinCode = mysqli_real_escape_string($con, $_POST['pinCode']);
    $paymentMethod = mysqli_real_escape_string($con, $_POST['paymentMethod']);

    // Prepare the order data for database insertion
    $products_json = mysqli_real_escape_string($con, json_encode($cart_items));
    $query = "INSERT INTO tbl_order_info (user_id, full_name, address, city, pin_code, payment_method, products, total_price) 
              VALUES ('$user_id', '$fullName', '$address', '$city', '$pinCode', '$paymentMethod', '$products_json', '$total_price')";

    if (mysqli_query($con, $query)) {
        // Clear the cart after successful order
        unset($_SESSION['cart'][$user_id]);
        echo "<script>alert('Order confirmed! Thank you, $fullName.'); window.location.href = 'success.php';</script>";
        header('Location:my_order.php');
    } else {
        echo "<script>alert('Failed to confirm order. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Shop - Bill Details</title>
    <style>
        body {
            background-color: #f7c6d7;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #d2366e;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #d2366e;
            color: white;
        }

        .details label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #555;
        }

        .details .payment-method {
            display: inline-flex;  /* Use inline-flex for aligning elements horizontally */
            align-items: center;   /* Center the radio button and label vertically */
            font-weight: normal;
            color: #555;
        }

        .details input[type="radio"] {
            margin-right: 10px;  /* Space between the radio button and label */
            vertical-align: middle;
        }

        .details input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .total {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
        }

        .confirm {
            text-align: center;
            margin-top: 20px;
        }

        button {
            background-color: #d2366e;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1em;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #b52d5a;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Bill Details</h1>

        <!-- Bill Details Section -->
        <table>
            <tr>
                <th>Name</th>
                <th>Price</th>
            </tr>
            <?php foreach ($cart_items as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td>₹<?php echo htmlspecialchars($product['price']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="total">Total: ₹<?php echo $total_price; ?></p>

        <!-- User Details Form -->
        <form method="POST">
            <div class="details">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" placeholder="Enter your address" required>

                <label for="city">City:</label>
                <input type="text" id="city" name="city" placeholder="Enter your city" required>

                <label for="pinCode">Pin Code:</label>
                <input type="text" id="pinCode" name="pinCode" placeholder="Enter your pin code" required>

                <label>Payment Method:</label>
                    <div class="payment-method">
                        <input type="radio" name="paymentMethod" value="Cash on Delivery" checked>
                        <label>Cash on Delivery</label>
                    </div>
            </div>

            <div class="confirm">
                <button type="submit">Confirm Order</button>
            </div>
        </form>
    </div>
</body>
</html>