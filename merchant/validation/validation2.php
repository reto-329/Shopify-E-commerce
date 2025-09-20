<?php
  if(isset($_POST['signin'])){
    $er = array();


  if(empty($_POST['bname'])){
    $er['bname_error'] = "You have not entered your email";
  }else{
    $business_name = mysqli_real_escape_string($db, $_POST['bname']);
  }

  if(empty($_POST['password'])){
    $er['pw'] = "You have not entered your password";
  }else{
    $pword = mysqli_real_escape_string($db, $_POST['password']);
  }
  if (empty($er)){

    $query = mysqli_query($db, "SELECT * FROM merchant
                                WHERE business_name = '".$business_name."'AND password = '".$pword."'")
                                or die(mysqli_error($db));

                if(mysqli_num_rows($query) > 0) {
                $result = mysqli_fetch_array($query);
                   echo $result[0]."<br>";
                   echo $result[6]."<br>";

                //Below we establish session variables for the merchant logging in.

                $_SESSION['merchant_id'] = $result[0];
                // $_SESSION['merchant_email'] = $result[1];
                $_SESSION['brand_name'] = $result[6];

                //we now redirect the user into the homepage
                header("location:dashboard.php");
                }else{
                    $err_msg = "Invalid Email Address and/or Password";
                    header("location:index.php?msg=$err_msg");
  }    
}
  }

if(isset($_GET['err_msg'])){
    echo "<h4 class = \"err\">".$_GET['err_msg']."</h4>";
  }
