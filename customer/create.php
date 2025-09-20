<?php 
    $db=mysqli_connect("localhost","root", "", "ecommerce")or die(mysqli_error($db));

    if(isset($_POST["register"])){

      if(empty($_POST["fname"])){
        $err["fname"]="Enter your FirstName";
    }else{
    $fname = mysqli_real_escape_string($db,($_POST["fname"]));
    }

    if(empty($_POST["lname"])){
      $err["lname"]="Enter your LastName";
    }else{
      $lname= mysqli_real_escape_string($db,($_POST["lname"]));
    }

    if(empty($_POST["email"])){
      $err["email"]="Enter your Email";
    }else{
      $email= mysqli_real_escape_string($db,($_POST["email"]));
    }

    if(empty($_POST["pword"])){
      $err["pword"]="Enter your Password";
    }else{
      $pword =  mysqli_real_escape_string($db,($_POST["pword"]));
    }



if(empty($err)){
  $insert= mysqli_query($db,"INSERT INTO customer VALUES (NULL,
                                                          '".$fname."',
                                                           '".$lname."',
                                                           '".$email."',
                                                           '".$pword."'
                                                          ) ")
                                                          or die(mysqli_error($db));

            
      // header("location:app.php");
      // echo "<h4> Details Successfully Captured</h4>";
  

 }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>::CREATE ACCOUNT::</title>
  <style>
  body {
  font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
  background-image: linear-gradient(to right, white, blue);
}

div {
  box-shadow: 0px 0px 10px 0px black;
  margin: 40px auto;
  max-width: 500px;
  height: auto;
  padding: 30px;
  border-radius: 10px;
  /*background-image: linear-gradient(to right, grey, #007bff);*/
  background-color: white;
}

input[type="text"],
input[type="email"],
input[type="password"] {
  width: calc(100% - 22px);
  height: 30px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
  margin-bottom: 10px;
}

input[type="submit"] {
  width: 100%;
  height: 40px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  margin-top: 10px;
  font-size: 17px;
}

.form-element {
  margin-bottom: 15px;
}

p {
  margin-bottom: 5px;
  font-weight: bold;
  color: black;
}

h3 {
  font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
  font-weight: bold;
  margin-bottom: 15px;
  color: black;
}

input[type="submit"]:hover {
  background-color: grey;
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
    
   
    <div>

      <?php
        // Place the success message here
        if(isset($insert) && $insert){
        echo "<h4 style='color: green;'> Details Successfully Captured</h4>";
        }
      ?>
      <h3>Create Account</h3>
      <p>First Name
        <input type="text" name="fname"  class="form-element" value="<?php if(isset($fname)) echo $fname ?>">
        <span class="err"><?php if (isset($err['fname'])) echo $err['fname'] ?></span>
      </p>
      <p>Last Name
        <input type="text" name="lname"  class="form-element">
        <span class="err"><?php if (isset($err['lname'])) echo $err['lname'] ?></span>
      </p>
      <p>Email
        <input type="email" name="email" class="form-element">
        <span class="err"><?php if (isset($err['email'])) echo $err['email'] ?></span>
      </p>
      <p>Password
        <input type="password" name="pword" class="form-element">
        <span class="err"><?php if (isset($err['pword'])) echo $err['pword'] ?></span>
      </p>
      <br>
      <br>
      <input type="submit" value="Create" class="form-element" name="register">
    </div>
  </form>
  
</body>
</html>
