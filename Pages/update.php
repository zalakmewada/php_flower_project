<?php
$con=mysqli_connect('localhost','root','','db_flower');
if (isset($_POST['product_id']))
{
    $product_id = $_POST['product_id'];
    $query = "SELECT * FROM tbl_flower_info WHERE id = $product_id";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) 
    {
        $product = mysqli_fetch_assoc($result);
    } else 
    {
        echo "Product not found.";
        exit;
    }

}

// If the form is submitted, update the product
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['file1']['name'];
    $image_temp = $_FILES['file1']['tmp_name'];

    // Sanitize input
    $name = htmlspecialchars($name);
    $price = htmlspecialchars($price);

    // If a new image is uploaded, handle the image upload
    if ($image) {
        $path = "upload/";
        $image = uniqid() . "_" . basename($image);
        $destination = $path . $image;
        if (!move_uploaded_file($image_temp, $destination)) {
            echo "Error uploading the image.";
            exit;
        }
    } else {
        $image = $product['image']; // Retain the old image if no new image is uploaded
    }

    // Update the product details in the database
    // Update the product details in the database
    $query = "UPDATE tbl_flower_info SET name = ?, price = ?, image = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("sssi", $name, $price, $image, $product_id);

    if ($stmt->execute()) {
        header("Location:admin_insert_update.php");
        exit;
    } else {
        echo "Error updating product: " . $stmt->error;
    }

   $stmt->close(); // Close the statement

}


/*
$con=mysqli_connect('localhost','root','','db_flower');

// Check if product_id is set
if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Fetch product data based on the product_id
    $query = "SELECT * FROM tbl_flower_info WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "Product not found.";
        exit;
    }
} else {
    echo "Product ID not found.";
    exit;
}

// If the form is submitted, update the product
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['file1']['name'];
    $image_temp = $_FILES['file1']['tmp_name'];

    // Sanitize input
    $name = htmlspecialchars($name);
    $price = htmlspecialchars($price);

    // If a new image is uploaded, handle the image upload
    if ($image) {
        $path = "upload/";
        $image = uniqid() . "_" . basename($image);
        $destination = $path . $image;
        if (!move_uploaded_file($image_temp, $destination)) {
            echo "Error uploading the image.";
            exit;
        }
    } else {
        $image = $product['image']; // Retain the old image if no new image is uploaded
    }

    // Update the product details in the database
    $query = "UPDATE tbl_flower_info SET name = ?, price = ?, image = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("sssi", $name, $price, $image, $product_id);

    if ($stmt->execute()) {
        header("Location:admin_insert_update.php");
        exit;
    } else {
        echo "Error updating product: " . $stmt->error;
    }

   $stmt->close(); // Close the statement
}*/


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <style>
        body {
            background-color: #f7c6d7; /* Baby Pink Background */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #d2366e; /* Dark Pink */
            margin-top: 50px;
        }

        .form-container {
            width: 80%;
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            font-size: 1.1em;
            color: #333;
            display: block;
            margin-top: 10px;
        }

        input[type="text"], input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #d2366e; /* Dark Pink */
            color: white;
            padding: 12px 20px;
            font-size: 1.1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #b52d5a;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Update Product</h1>

    <form method="POST" enctype="multipart/form-data">
        <label for="name">Flower Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $product['name']; ?>" required>

        <label for="price">Price:</label>
        <input type="text" id="price" name="price" value="<?php echo $product['price']; ?>" required>

        <label for="file1">Flower Image:</label>
        <input type="file" name="file1">

        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="submit" name="update" value="Update Product">
    </form>
</div>

</body>
</html>
