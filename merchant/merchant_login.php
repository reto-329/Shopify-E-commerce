<?php

session_start();

$db=mysqli_connect("localhost","root", "", "ecommerce")or die(mysqli_error($db));

if(isset($_POST['signin'])){
    $er = array();

    if(empty($_POST['bname'])){
        $er['bname_error'] = "You have not entered your Business Name";
    }else{
        $business_name = mysqli_real_escape_string($db, $_POST['bname']);
    }

    if(empty($_POST['password'])){
        $er['pw'] = "You have not entered your password";
    }else{
        $pword = mysqli_real_escape_string($db, $_POST['password']);
    }

    if (empty($er)){
        $query = mysqli_query($db, "SELECT * FROM merchant WHERE business_name = '".$business_name."'AND password = '".$pword."'") or die(mysqli_error($db));

        if(mysqli_num_rows($query) == 1) {
            $result = mysqli_fetch_array($query);
            $_SESSION['merchant_id'] = $result[0];
            $_SESSION['brand_name'] = $result[6];
            header("location:dashboard.php");
        }else{
            $err_msg = "Invalid Business Name and/or Password";
            header("location:merchant_login.php?msg=$err_msg");
        }    
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothify Sign In</title>
    <style>
        body {
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            border: 1px solid rgb(48, 0, 48);
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card h4 {
            margin-top: 20px;
            margin-bottom: 30px;
            font-size: 1.5rem;
        }

        .card p {
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group img {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .input-group input {
            width: calc(100% - 50px);
            padding-left: 40px;
            height: 40px;
            border: none;
            border-bottom: 2px solid black;
            border-radius: 5px;
            outline: none;
        }

        .button {
            width: 100%;
            height: 40px;
            border-radius: 5px;
            border: none;
            background-color: #0056b3;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #004182;
        }

        .signup {
            color: black;
            font-size: 0.9rem;
        }

        .signup a {
            color: black;
            text-decoration: none;
        }

        .signup a:hover {
            text-decoration: underline;
        }

        .err {
            color: red;
            font-family: cursive;
            font-size: small;
        }

        .error {
            color: red;
            font-family: cursive;
            font-size: small;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h4>Welcome to Clothify</h4>
        <p>Sell on Clothify to get a rewarding sale experience.</p>

        <form action="" method="post" enctype="multipart/form-data">
            <?php if(isset($_GET['msg'])) {
                echo "<h4 class=\"error\" style=\"font-size: 18px; color: red;\">".$_GET['msg']."</h4>";
            } ?>
            <div class="input-group">
                <img src="./img/icons8-username-30.png" alt="" style="width: 25px; height: 25px;">
                <input type="text" name="bname" placeholder="Business Name">
                <span class="err"><?php if(isset($er['bname_error'])) echo $er['bname_error'] ?></span>
            </div>
            <div class="input-group">
                <img src="./img/padlock.png" alt="" style="width: 25px; height: 25px;">
                <input type="password" name="password" placeholder="Password">
                <span class="err"><?php if(isset($er['pw'])) echo $er['pw'] ?></span>
            </div>
            <input type="submit" name="signin" value="Sign In" class="button">
        </form>
        <div class="signup">
            <p>Don't have an account? <a href="merchant_index.php">Sign Up</a></p>
            <p><a href="../index.php">Back to Home <img src="img/icon/right-from-bracket-solid.svg" width="15px"></a></p>
        </div>
    </div>
</div>
</body>
</html>