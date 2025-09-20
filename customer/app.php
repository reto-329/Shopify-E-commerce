<?php

session_start();

$db=mysqli_connect("localhost","root", "", "ecommerce")or die(mysqli_error($db));



if(isset($_POST["register"])){
    $error=array();


    if(empty($_POST["email"])){
        $error["em"]= "Enter your Email Address";
    }else{
        $email=mysqli_real_escape_string($db,$_POST["email"]);
}


if(empty($_POST["password"])){
    $error["pass"]= "Enter Your Passsword";
}else{
    $password=mysqli_real_escape_string($db,$_POST["password"]);
}

if(empty($error)){
    $query= mysqli_query( $db,"SELECT * FROM customer WHERE email='".$email."' AND password='".$password."'") or die(mysqli_error($db));

   

    if(mysqli_num_rows($query)== 1){

        $r=mysqli_fetch_array($query);

        

        $_SESSION["customer_id"]= $r["0"];
        $_SESSION["customer_email"]= $r["4"];
        $_SESSION["customer_firstname"] = $r["1"];

        header("location:home.php");
}else{
    $err_msg= "Invalid Email Address and/or password";
    header("location:app.php?err_msg=$err_msg");
}
}

} 







?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>::LOGIN::</title>
  <style>
    body {
      font-family: Arial, sans-serif;  
      background-image: linear-gradient(to right, white, blue);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    form {
      width: 300px;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h3 {
      margin-top: 0;
      margin-bottom: 20px;
      text-align: center;
    }

    label {
      display: block;
      margin-bottom: 10px;
    }

    input[type="email"],
    input[type="password"] {
      width: calc(100% - 20px);
      height: 40px;
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
    }

    .password-input{
      width: calc(100% - 20px);
      height: 40px;
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
    }

    input[type="checkbox"] {
      margin-left: 5px; /* Added margin for checkbox */
    }

    input[type="submit"] {
      width: 100%;
      height: 40px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;  
      margin-top: 15px;
    }

    input[type="submit"]:hover {
      background-color: #3dcfde;
    }

    .password-reset {
      text-align: right;
      margin-bottom: 10px;
    }

    .toggle-password {
      cursor: pointer;
      color: #007bff;
      display: inline-block; /* Added to align with the checkbox */
    }

    .line {
      border-top: 1px solid black;
      margin: 20px 0;
    }

    .or {
      text-align: center;
      margin: 10px 0;
    }

    .create-account {
      text-align: center;
    }

    .create-account a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    .err{
    color: red;
    font-family: cursive;
    font-size: 15px;
  }


  </style>
</head>
<body>


  <form action="" method="post">
    <h3>Login</h3>

   <?php if(isset($_GET['err_msg'])) {
            echo "<h4 class=\"err\">".$_GET['err_msg']."</h4>";
        }

    ?>

    <label for="email">Email</label>
    <span class="err"><?php if(isset($error['email'])) echo $error['email'] ?></span>
    <input type="email" id="email" name="email">
    <div class="password-reset">
      <a href="password.php">Reset your password?</a>
    </div>
    <label for="password">
      Password
      <br><span class="err"><?php if(isset($error['password'])) echo $error['password'] ?></span>
      <input type="password" id="password" class="password-input" name="password">
      <input type="checkbox" onclick="togglePassword()"> <span class="toggle-password">Show</span>
    </label>
    <br>
    <input type="submit" value="Sign In" name="register">
    <div class="line"></div>
    <p class="or">or</p>
    <div class="create-account"><a href="create.php">Create Account</a></div>
    <div class="create-account"><a href="../home.php" style="color: purple;">Back to Home <img src="img/icon/right-from-bracket-solid.svg" width="15px"></a></div>
  </form>
  
  <script>
    function togglePassword() {
      var passwordInput = document.getElementById('password');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
      } else {
        passwordInput.type = 'password';
      }
    }
  </script>
</body>
</html>