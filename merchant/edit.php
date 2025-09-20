<?php

   session_start();

    // Establish database connection
    include('../db/auth.php');
   authenticate();
   
    $mid = $_SESSION['merchant_id'];
    $bname = $_SESSION['brand_name'];




    $product_id = $_GET['id'];

   $select = mysqli_query($db, "SELECT * FROM product WHERE product_id = '".$product_id."'")
   or die(mysqli_error($db));

   $result = mysqli_fetch_array($select);

   extract($result);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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

        .main-content form {
            max-width: 500px;
            margin: 0 auto;
            text-align: center;
        }

        .main-content form h3 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        .main-content form p {
            margin-bottom: 20px;
            text-align: left;
            color: #666;
        }

        .main-content form input[type="text"],
        .main-content form input[type="number"],
        .main-content form textarea,
        .main-content form select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .main-content form input[type="file"] {
            margin-top: 10px;
        }

        .main-content form input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }

        .main-content form input[type="submit"]:hover {
            background-color: #45a049;
        }

        textarea {
            resize: none;
        }

        .err {
            color: #dc3545;
            font-weight: bold;
            margin-top: 5px;
            display: block;
            text-align: left;
            font-size: 0.8rem;
        }

        @media screen and (min-width: 768px) {
            .container {
                flex-direction: row;
            }

            .sidebar {
                flex: 0 0 20%;
                margin-right: 20px;
                margin-bottom: 0;
            }

            .main-content {
                flex: 0 0 calc(80% - 20px); /* Adjusted width to match the first snippet */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <ul>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="view-product.php">View Product</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <form action="" method="post" enctype="multipart/form-data">

                <h3>Edit Page for Product ID <?php echo $product_id ?> </h3>
                <?php 

                    // Handle form submission
 if(isset($_POST['edit'])) {
    $error = array();

    // Define allowed file types and maximum file size
    $extension = array('image/png', 'image/jpg', 'image/jpeg', 'image/webp');
    $default_size = 2097152; // 2MB

    // Validate form inputs
    if(empty(($_POST['pname']))){
       $error['pdname'] = "Enter your Product name";
    }else{
        $pname = mysqli_real_escape_string($db, $_POST['pname']);
    }
    if(empty(($_POST['description']))){
        $error['pdescription'] = "Please enter your Product Description";
     }else{
         $description = mysqli_real_escape_string($db, $_POST['description']);
     }
     if(empty(($_POST['category']))){
        $error['category'] = "Select your Product Category";
     }else{
         $category = mysqli_real_escape_string($db, $_POST['category']);
     }
     if(empty(($_POST['price']))){
        $error['price'] = "please enter your Product Price";
     }else{
         $price = mysqli_real_escape_string($db, $_POST['price']);
     }
     if(empty(($_POST['stock']))){
        $error['stock'] = "Please enter your Product Stock";
     }else{
         $stock = mysqli_real_escape_string($db, $_POST['stock']);
     }
     


    // Check if there are no errors before proceeding with file upload
    if (empty($error)) {
        // Check if the file was uploaded successfully
        if (!empty($_FILES['upload']['tmp_name']) && is_uploaded_file($_FILES['upload']['tmp_name'])) {
            if (!in_array($_FILES['upload']['type'], $extension)) {
                $error['type_err'] = "This file type is not accepted";
            } elseif ($_FILES['upload']['size'] > $default_size) {
                $error['size_err'] = "Image size is too large. Maximum allowed size is " . $default_size;
            } else {
                // Generate a unique filename to prevent overwriting
                $image = uniqid() . '_' . str_replace(" ", "_", $_FILES['upload']['name']);
                $destination = "../product_images/" . $image;

                // Check if the destination directory exists, if not, create it
                if (!file_exists("../product_images/")) {
                    mkdir("../product_images /", 0777, true);
                }

                // Move the uploaded file to the destination directory
                if (!move_uploaded_file($_FILES['upload']['tmp_name'], $destination)) {
                    $error['upload_err'] = "File not successfully uploaded";
                }
            }
        } else {
            $error['upload_err'] = "No image uploaded";
        }
    }

    // If there are no errors, proceed with database insertion

    if(empty($error)) {
    $query = mysqli_query($db, "UPDATE product SET  
                                product_name = '".$pname."',
                                product_desc = '".$description."',
                                category_id = '".$category."',
                                price = '".$price."',
                                stock = '".$stock."',
                                product_image= '".$image."'
                                WHERE product_id = '".$product_id."'")
            or die(mysqli_error($db));

       // Check if the update was successful
    if ($query) {
                $msg = "Product with ID $product_id has been successfully edited";
                
                // Set success message in session variable
                $_SESSION['success_msg'] = $msg;

                // Redirect to view-product.php using JavaScript
                echo "<script>window.location.href = 'view-product.php';</script>";
                exit(); // Ensure that script execution stops after redirection
            }
}

}




                 ?>

                
                <p><input type="text" name="pname" placeholder="Product Name" value="" required>
                    <span class="err"><?php if (isset($error['pname'])) echo $error['pname'] ?></span>
                </p>
                <p><textarea name="description" placeholder="Product Description" rows="4" value="" required></textarea>
                    <span class="err"><?php if (isset($error['description'])) echo $error['description'] ?></span>
                </p>
                
                <?php $select = mysqli_query($db, "SELECT * FROM category") or die(mysqli_error($db)) ?>

                <p><select name="category" required>
                                <option value="">Select Category</option>
                    <?php while($r = mysqli_fetch_array($select)) { ?>
                    
                    <option value="<?php echo $r[0] ?>"><?php echo $r[1] ?></option>

                    <?php } ?> 
                           </select>
                           <span class="err"><?php if (isset($error['category'])) echo $error['category'] ?></span>
                </p>

                <p><input type="number" name="price" placeholder="Price" value="" required>
                    <span class="err"><?php if (isset($error['price'])) echo $error['price'] ?></span>
                </p>
                <p><input type="number" name="stock" placeholder="Stock" value="" required>
                    <span class="err"><?php if (isset($error['stock'])) echo $error['stock'] ?></span>
                </p>
                <p><input type="file" name="upload" value="" required>
                    <span class="err"><?php if (isset($error['type_err'])) echo $error['type_err'] ?></span>
                    <span class="err"><?php if (isset($error['size_err'])) echo $error['size_err'] ?></span>
                    <span class="err"><?php if (isset($error['upload_err'])) echo $error['upload_err'] ?></span>
                </p>
                <p><input type="submit" name="edit" value="Edit Product"></p>
            </form>
        </div>
    </div>
</body>
</html>