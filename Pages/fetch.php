<?php 
session_start();
$con = mysqli_connect('localhost', 'root', '', 'flower_Shop');

if (isset($_GET['id'])) { 
    $id = $_GET['id'];
    $select = "SELECT * FROM products WHERE id=$id";
    $res = mysqli_query($con, $select);
    $row = mysqli_fetch_assoc($res);
    $path = "upload/" . $row['photo'];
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
            $q = "SELECT * FROM products";
            $res = mysqli_query($con, $q);
            $record = mysqli_num_rows($res);

            if ($record > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo "₹" . $row['price']; ?></td>
                        <td><img src="<?php echo 'upload/' . $row['photo']; ?>" alt="<?php echo $row['name']; ?>"></td>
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

</body>
</html>
