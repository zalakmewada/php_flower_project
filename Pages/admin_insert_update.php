<?php
$con=mysqli_connect('localhost','root','','db_flower');

// Check if the form is submitted
if (isset($_POST['submit'])) 
{
    // Get form data
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['file1']['name'];
    
    // Set the path where the file will be stored
    $path = "upload/";
    $source = $_FILES['file1']['tmp_name'];
    $destination = $path . $image;

    // Move the uploaded file to the specified location
    $ans = move_uploaded_file($source, $destination);

    if ($ans) {
        // Insert product data into the database
        $q = "INSERT INTO tbl_flower_info (name, price, image) VALUES ('$name', '$price', '$image')";
        $res = mysqli_query($con, $q);
        if ($res)
         {
            // Redirect to avoid form resubmission
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Error in Inserting product.";
        }
      
    }
}



if (isset($_POST['delete'])) 
{
    // Get product ID from the hidden input field
    $product_id = $_POST['product_id'];

    // Perform delete query
    $delete_query = "DELETE FROM tbl_flower_info WHERE id = '$product_id'";
    $delete_result = mysqli_query($con, $delete_query);

    if ($delete_result) {
        // Redirect to avoid form resubmission
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error in  deleting product.";
    }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Product List</title>
    <style>
        /* General Page Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #fce4ec; /* Light Pink */
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #e91e63; /* Dark Pink */
        }

        /* Form Styling */
        .form-container {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fce4ec;
        }
        .form-container h2 {
            margin-bottom: 15px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="file"] {
            width: calc(100% - 22px);
            padding: 8px 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #e91e63;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
        button:hover {
            background-color: #c2185b;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #f8bbd0; /* Light Pink */
            color: #333;
            padding: 10px;
            text-align: center;
        }
        td {
            padding: 10px;
            text-align: center;
        }
        img {
            width: 80px;
            height: auto;
            border-radius: 5px;
        }

        /* Buttons */
        .action-buttons button {
            margin: 5px;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            color: #fff;
            cursor: pointer;
        }
        .update-button {
            background-color: #4CAF50;
        }
        .update-button:hover {
            background-color: #388E3C;
        }
        .delete-button {
            background-color: #f44336;
        }
        .delete-button:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Manage Products Section -->
        <h1>Manage Flower Products</h1>
        <div class="form-container">
            <h2>Add New Product</h2>
            <!-- First Form Section -->
            <form method="POST" enctype="multipart/form-data">
                <label for="name">Flower Name:</label>
                <input type="text" name="name" id="name" placeholder="Enter flower name" required>

                <label for="price">Price:</label>
                <input type="text" name="price" id="price" placeholder="Enter flower price" required>

                <label for="file1">Flower Image:</label>
                <input type="file" name="file1" required>

                <button type="submit" name="submit" value="submit">Add Product</button>
            </form>
        </div>

        <!-- Product List Section -->
        <h1>Flower Product List</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Database connection
                $con = mysqli_connect('localhost', 'root', '', 'db_flower');

                // Fetch products from the database
                $query = "SELECT * FROM tbl_flower_info";
                $result = mysqli_query($con, $query);

                // Loop through each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>₹" . htmlspecialchars($row['price']) . "</td>";
                    echo "<td><img src='upload/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'></td>";
                    echo "<td class='action-buttons'>";
                    echo "<form method='post' action='update.php' style='display:inline;'>
                            <input type='hidden' name='product_id' value='" . htmlspecialchars($row['id']) . "'>
                            <button type='submit' class='update-button'>Update</button>
                          </form>";
                    echo "<form method='post' action='" . $_SERVER['PHP_SELF'] . "' style='display:inline;'>
                            <input type='hidden' name='product_id' value='" . htmlspecialchars($row['id']) . "'>
                            <button type='submit' name='delete' class='delete-button'>Delete</button>
                          </form>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

