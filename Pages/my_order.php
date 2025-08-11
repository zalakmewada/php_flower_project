<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'db_flower');

// Check if the user is logged in
$user_id = $_SESSION['user_id']; 
if (!$user_id) {
    header('Location: login.php');
    exit();
}

// Fetch order details for the logged-in user
$query = "SELECT * FROM tbl_order_info WHERE user_id = '$user_id'";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #ff729f;
            color: white;
        }

        td {
            color: #555;
        }

        .no-orders {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin: 20px 0;
        }

    .continue-shopping {
    display: block;
    width: 200px;
    margin: 20px auto;
    padding: 10px 20px;
    text-align: center;
    background-color: #ff729f;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none; /* This removes the underline */
}

.continue-shopping:hover {
    background-color: #e6637d;
    text-decoration: none; /* Ensure no underline on hover */
}

    </style>
</head>
<body>
    <div class="container">
        <h1>My Orders</h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Products</th>
                    <th>Total Price</th>
                    <th>Address</th>
                    <th>Payment Method</th>
                    <th>Order Date</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td>
                            <?php 
                                $products = json_decode($row['products'], true);
                                foreach ($products as $product) {
                                    echo htmlspecialchars($product['name']) . " (₹" . htmlspecialchars($product['price']) . ")<br>";
                                }
                            ?>
                        </td>
                        <td>₹<?php echo htmlspecialchars($row['total_price']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?><br>
                            <?php echo htmlspecialchars($row['address']); ?><br>
                            <?php echo htmlspecialchars($row['city']) . " - " . htmlspecialchars($row['pin_code']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                        <td><?php echo date('d-M-Y H:i:s', strtotime($row['order_date'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-orders">You have not placed any orders yet.</p>
        <?php endif; ?>

        <!-- Continue Shopping Button -->
        <a href="add_to_cart.php"><button class="continue-shopping">Continue Shopping</button></a>
    </div>
</body>
</html>