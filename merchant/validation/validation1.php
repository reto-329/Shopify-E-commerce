<?php  
  if(isset($_POST['signup'])){

    $error = array();

    $extension = array('image/png', 'image/jpg', 'image/jpeg');
    $default_size = 2097152;

    if(empty(($_POST['email']))){
       $error['email_err'] = "Enter your email";
    }else{
        $mail = mysqli_real_escape_string($db, $_POST['email']);
    }
    if(empty(($_POST['fname']))){
        $error['fname_err'] = "Please enter your firstname";
     }else{
         $fn = mysqli_real_escape_string($db, $_POST['fname']);
     }
     if(empty(($_POST['lname']))){
        $error['lname_err'] = "Please enter your lastname";
     }else{
         $ln = mysqli_real_escape_string($db, $_POST['lname']);
     }
     if(empty(($_POST['password']))){
        $error['password_err'] = "please enter your password";
     }else{
         $pword = mysqli_real_escape_string($db, $_POST['password']);
     }
     if(empty(($_POST['bname']))){
        $error['bname_err'] = "Please enter your business name";
     }else{
         $business_name = mysqli_real_escape_string($db, $_POST['bname']);
     }
     if(empty(($_POST['bid']))){
        $error['bid_err'] = "Please enter your business id";
     }else{
         $business_id = mysqli_real_escape_string($db, $_POST['bid']);
     }
     if(empty($_POST['description'])){
        $error['desc_err'] = "Enter Description of Asset";
    }else{
        $description = mysqli_real_escape_string($db, $_POST['description']);
    }
    if(!in_array($_FILES['upload']['type'], $extension)){
        $error['type_err'] = "This file is not accepted";
    }elseif($_FILES['upload']['size'] > $default_size){
        $error['size_err'] = "Image file is too large. Maximum allowed size is"  .$default_size;
    } else {

        $filename = str_replace(" ", "_", $_FILES['upload']['name']) ;

        $destination = "../business_certificate/" .$filename;

        if(!move_uploaded_file($_FILES['upload']['tmp_name'], $destination)) {
            $error['upload_err'] = "File Not Successfully Added";
        }
    }
    if(empty($error)) {
        //Check if the email the user provider already exist in our db
        $select = mysqli_query($db, "SELECT email FROM merchant WHERE email = '".$mail."'")
        or die(mysqli_error($db));

     if(mysqli_num_rows($select) > 0){
        $msg = "This email already exist. Please provide another";
        header("location: index.php?msg=$msg");
     }else{
        $insert = mysqli_query($db, "INSERT INTO merchant VALUES(NULL,
                                                             '".$mail."',
                                                             '".$fn."',
                                                             '".$ln."',
                                                             '".$pword."',
                                                             '".md5($pword)."',
                                                             '".$business_name."',
                                                             '".$business_id."',
                                                             '".$description."',
                                                             '".$filename."'
                                                             )")
        or die(mysqli_error($db));
        echo "<h3>Registration successful. You are now a Clothify Merchant</h3>";
     }
    
    }


}

?>