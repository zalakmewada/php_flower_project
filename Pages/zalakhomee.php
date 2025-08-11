<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Bliss - Home</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            color: #333;
            background-color: #f9f9f9;
        }

        a {
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
        }

        a:hover {
            color: #ffe3ed;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background-color: #ff6f91;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            font-family: 'Cursive';
        }

        .nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .nav li {
            margin-left: 1rem;
        }

        .nav li a {
            padding: 0.5rem 1rem;
            background-color: transparent;
            border-radius: 5px;
        }

        .nav li a:hover {
            background-color: #ffd9e1;
            color: #ff6f91;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 4rem 2rem;
            background-color:rgb(254, 182, 184);
            color: white;
            margin-bottom: 2rem;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero a {
            display: inline-block;
            padding: 1rem 2rem;
            font-size: 1rem;
            background-color: #ff6f91; /* Pink color */
            color: white;
            text-align: center;
            text-decoration: none; /* Remove underline */
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .hero a:hover
        {
            background-color: #ff5a7d; /* Slightly lighter pink on hover */
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .hero button {
            padding: 1rem 2rem;
            font-size: 1rem;
            background-color: #ff6f91;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .hero button:hover {
            background-color: #ff5a7d;
        }

        /* Featured Section */
        .featured {
            text-align: center;
            padding: 2rem 1rem;
        }

        .featured h2 {
            font-size: 2rem;
            color: #ff6f91;
            margin-bottom: 1.5rem;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .card {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 280px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card h3 {
            margin: 1rem 0;
            font-size: 1.2rem;
            color: #ff6f91;
        }

        .card p {
            padding: 0 1rem 1rem;
            color: #555;
        }

        /* Footer Section */
        .footer {
            text-align: center;
            padding: 1rem;
            background-color: #ff6f91;
            color: white;
        }

        .footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    
    <!-- Header Section -->
    <header class="header">
        <h1 class="logo">🌸 Flower Bliss</h1>
        <nav class="nav">
            <ul>
                <li><a href="zalakhomee.php">Home</a></li>
                <li><a href="about_contact.php">About Us</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="user_registration.php">Registration</a></li>
                <li><a href="my_order.php">My Order</a></li>
                
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to Flower Bliss</h1>
        <p>Experience the beauty and freshness of handpicked blooms.</p>
        <a href="login.php">Explore Now</a>

    </section>

    <!-- Featured Section -->
    <section class="featured">
        <h2>Our Top Picks</h2>
        <div class="cards">
            <div class="card">
                <img src="upload/rose_homepage.jpg" alt="Rose Bouquets">
                <h3>Rose Bouquets</h3>
                <p>Elegant and timeless roses for every occasion.</p>
            </div>
            <div class="card">
                <img src="upload/lily.webp" alt="Lily Arrangements">
                <h3>Lily Arrangements</h3>
                <p>Delicate lilies to brighten your day.</p>
            </div>
            <div class="card">
                <img src="upload/tulip.jpg" alt="Tulip Collection">
                <h3>Tulip Collection</h3>
                <p>Vibrant tulips that bring joy to every moment.</p>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
   
    <footer class="footer"> 
         <p>© 2024 Flower Bliss. All rights reserved.</p>
         <p style="padding-top: 10px;"> <a href="admin_login.php"    style="color: white; font-weight: bold;">Admin Login</a></p>
    </footer>

    
</body>
</html>




