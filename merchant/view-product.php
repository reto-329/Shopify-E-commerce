<?php
    session_start();

    // Establish database connection
    include('../db/auth.php');
   authenticate();

    $mid = $_SESSION['merchant_id'];
    $bname = $_SESSION['brand_name'];

    $fetch = mysqli_query($db, "SELECT * FROM product WHERE merchant_id = '".$mid."'") or die(mysqli_error($db));

    // Retrieve and unset success message from session variable
    $success_msg = isset($_SESSION['success_msg']) ? $_SESSION['success_msg'] : null;
    unset($_SESSION['success_msg']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>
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
            flex-wrap: wrap;
        }

        .sidebar {
            flex: 0 0 100%;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #666;
            font-weight: bold;
            display: block;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .sidebar ul li a:hover {
            background-color: #f0f0f0;
        }

        .main-content {
            flex: 1;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .main-content h1 {
            font-size: 24px;
        }


        .product-card {
            position: relative;
            flex: 0 0 calc(33.33% - 40px); /* Adjusted width to include padding */
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            margin-right: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            overflow: hidden; /* Hide overflow content */
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-btn-container {
            bottom: 0; /* Move the button container back to its original position on hover */
        }

        .product-card img {
            max-width: 100%; /* Ensure the image doesn't exceed the container width */
            height: 240px; /* Maintain aspect ratio */
            display: block; /* Center the image horizontally */
            margin: 0 auto; /* Center the image horizontally */
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .product-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .product-card p {
            color: #666;
            padding-bottom: 20px;
        }

        .product-btn-container {
            position: absolute;
            bottom: -50px; /* Initially hide the button container */
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between; /* Distribute space between buttons */
            transition: bottom 0.3s ease; /* Smooth transition */
        }

        .product-btn-container a {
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
        }

        .product-btn-container a:hover {
            background-color: #45a049;
        }

        hr {
            width: 100%;
            border: none;
            height: 1px;
            background-color: #ccc;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        marquee {
            font-weight: lighter;
            color: #333;
            padding-top: 20px;
            font-size: 15px;
        }


        @media screen and (min-width: 768px) {
            .container {
                flex-direction: row;
            }

            .sidebar {
                flex: 0 0 20%;
                margin-right: 20px;
                margin-bottom: 20px; /* Added margin to match spacing */
            }

            .main-content {
                flex: 1; /* Adjusted width to match the first snippet */
            }
        }
    </style>
</head>
<body>
    <div class="container">
                    <?php if ($success_msg): ?>
                  <div class="success-message" style="font-size: 20px; color: red;">
                        <?php echo htmlspecialchars($success_msg); ?>
                  </div>
            <?php endif; ?>
        <div class="sidebar">
            <ul>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="view-product.php">View Product</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1 class="header">Logged in Merchant: <?php echo $bname ?></h1><br>
            <h3>Number of Uploads: <?php echo mysqli_num_rows($fetch) ?></h3>
            <marquee behavior="" direction="">Products Uploaded</marquee>
            
            <hr>
            <br>
            <br>

            <?php while ($result = mysqli_fetch_array($fetch)) {?>
                <div class="product-card">
                    <img src="../product_images/<?php echo $result[6] ?>">
                    <h3>₦‎<?php echo $result[4] ?></h3>
                    <h3><?php echo $result[1] ?></h3>
                    <p><?php echo $result[2] ?></p>
                    <div class="product-btn-container">
                        <a href="edit.php?id=<?php echo $result[0]?>" class="edit-product-btn">Edit</a>
                        <a href="remove.php?id=<?php echo $result[0]?>" class="remove-product-btn">Remove</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>