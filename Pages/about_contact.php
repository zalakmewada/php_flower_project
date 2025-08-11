<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fce4ec; /* Soft baby pink */
            color: #333;
        }

        /* Header Section */
        header {
            background-color:rgb(243, 73, 133); /* Soft pink */
            padding: 20px;
            text-align: center;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            margin: 0;
            font-size: 2.5em;
            font-family: 'Cursive', sans-serif;
        }

        header p {
            font-size: 1.2em;
            margin: 5px 0 0;
        }

        /* Main Content Section */
        .content {
            padding: 40px;
            text-align: center;
            background-color: white;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .content h2 {
            color: #f06292; /* Soft pink heading color */
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 1.2em;
            color: #555;
            line-height: 1.8;
            max-width: 800px;
            margin: auto;
            margin-bottom: 20px;
        }

        .content img {
            max-width: 600px;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Footer Section */
        footer {
        background-color:rgb(243, 73, 133); /* Soft pink */
        padding: 20px;
        color: white;
        text-align: center;
        box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
    }

    footer h3 {
        font-size: 1.5em;
        margin-bottom: 10px;
    }

    .admin-container {
        display: flex;
        justify-content: center; /* Center the two sections */
        gap: 300px; /* Space between the two sections */
    }

    .admin-info {
        text-align: left;
        font-size: 1em;
    }

    .admin-info span {
        display: block;
        margin-top: 5px;
    }

        /* Back Button */
        .back-button {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background-color: #f06292; /* Soft pink */
            text-decoration: none; /* Removes underline */
            color: white;
            border: none;
            padding: 15px 25px;
            font-size: 1em;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease;
        }

        .back-button:hover {
            background-color: #ec407a; /* Darker pink */
        }
    </style>
</head>
<body>

<header>
        <h1>Welcome to Flower Bliss</h1>
        <p>Your one-stop shop for the freshest flowers</p>
    </header>

    <!-- Main Content Section -->
    <div class="content">
        <h2>About Us</h2>
        <p>At Flower Bliss, we believe in spreading love, joy, and happiness through the beauty of flowers. We are passionate about providing our customers with the freshest, most vibrant blooms, perfect for every occasion.</p>

        <p>Whether you're looking for a beautiful bouquet for a loved one, floral arrangements for a wedding, or simply want to brighten your day, we've got you covered. Thank you for choosing Flower Bliss, where beauty blossoms every day!</p>

        <img src="upload/about_us_pic.jpeg" alt="Beautiful Roses">
       

    </div>

    <!-- Back Button -->
  
    <a href="zalakhomee.php" class="back-button">Back</a>
    <!-- Footer Section -->
    <footer>
    <h3>Contact Information</h3>
    <div class="admin-container">
    <div class="admin-info">
            <strong>Nency Modi</strong>
            <span>Email: nency.modi@gmail.com</span>
            <span>Mobile: +91 84878 53696</span>
        </div>
        <div class="admin-info">
            <strong>Zalak Mewada</strong>
            <span>Email: zalak.mewada@gmail.com</span>
            <span>Mobile: +91 79909 27988</span>
        </div>
        
    </div>
</footer>
    
</body>
</html>

