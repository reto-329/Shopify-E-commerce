<?php

   session_start();

    // Establish database connection
    include('../db/auth.php');
   authenticate();
   

   $mid = $_SESSION['merchant_id'];
//    $memail = $_SESSION['merchant_email'];
   $bname = $_SESSION['brand_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothify | Merchant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .sidebar {
            flex: 0 0 250px;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-right: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .menu {
            list-style: none;
            padding: 0;
        }

        .menu li {
            margin-bottom: 10px;
        }

        .menu li a {
            text-decoration: none;
            color: #666;
            font-weight: bold;
            display: block;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .menu li a:hover {
            background-color: #f0f0f0;
        }

        .main-content {
            flex: 1;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .product-category {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .product-card {
            flex: 0 0 calc(33.33% - 20px);
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden; /* Hide the button container by default */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .product-card:hover .add-product-btn-container {
            transform: translateY(0); /* Show the button container when card is hovered over */
        }

        .product-card img {
            max-width: 100%;
            max-height: 100%; /* Adjusted max-height to fit within the card */
            border-radius: 5px;
            object-fit: contain; /* Fit the image within the card */
            margin-bottom: 10px;
        }

        .product-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .product-card p {
            color: #666;
            padding-bottom: 50px;
        }

        .add-product-btn-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            transform: translateY(100%); /* Hide the button container initially */
            transition: transform 0.3s ease;
        }

        .add-product-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: block;
            width: 100%;
        }

        .add-product-btn:hover {
            background-color: #45a049;
        }

        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: stretch;
            }

            .sidebar {
                flex: 0 0 100%;
                margin-right: 0;
                margin-bottom: 20px;
            }

            .product-card {
                flex: 0 0 100%;
            }

            .product-card img {
                max-width: 100%;
                height: 400px; /* Set a fixed height for all images */
                border-radius: 5px;
                margin-bottom: 10px;
                object-fit: cover; /* Maintain aspect ratio */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="logo">Clothify</div>
            <ul class="menu">
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="view-product.php">View Product</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1 class="header">Logged in Merchant: <?php echo $bname ?></h1>
            <marquee behavior="" direction="">You are now logged in</marquee>
            <hr>
            <br>
            <br>
            <div class="product-category">
                <div class="product-card">
                    <img src="./img/men2.jpg" alt="Men Wears">
                    <h3>Men Wears</h3>
                    <p>Everything Men Fashion. From casual wears to corporate wears to traditional bespoke attires, and even jerseys.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
                <div class="product-card">
                    <img src="./img/women2.jpg" alt="Women Fashion">
                    <h3>Women Fashion</h3>
                    <p>Women Fashion and clothing. Elegant, casual, corporate. All clothing and fashion items for women.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
                <div class="product-card">
                    <img src="./img/shoes.jpg" alt="Shoes">
                    <h3>Shoes</h3>
                    <p>One stop collection for shoes for women, men and children.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
                <div class="product-category">
                <div class="product-card">
                    <img src="./img/access1.jpg" alt="Accessories">
                    <h3>Accessories</h3>
                    <p>Dealers in accessories ranging from classic bags, wristwatch, headbands, cufflinks, and every complementary fashion item.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
                <div class="product-card">
                    <img src="./img/perfume1.jpg" alt="Perfumes">
                    <h3>Perfumes</h3>
                    <p>All brands of Perfumes to give your customers a unique fragrance wherever they go.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
                <div class="product-card">
                    <img src="./img/children1.jpg" alt="Children Fashion">
                    <h3>Children Fashion</h3>
                    <p>Dealers of all kinds of children wears from pinafore to gown, dress, shorts and trousers.</p>
                    <div class="add-product-btn-container">
                        <a href="" class="add-product-btn">Add Product</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>