<?php
session_start();

// Establish database connection


// Handle form submission
if (isset($_POST['signup'])) {
    $error = array();

    // Define allowed file types and maximum file size
    $extension = array('image/png', 'image/jpg', 'image/jpeg');
    $default_size = 2097152; // 2MB

    // Validate form inputs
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
        $error['desc_err'] = "Enter Description of your Business";
    }else{
        $description = mysqli_real_escape_string($db, $_POST['description']);
    }

    // Check if there are no errors before proceeding with file upload
    if (empty($error)) {
        // Check if the file was uploaded successfully
        if (!empty($_FILES['upload']['tmp_name']) && is_uploaded_file($_FILES['upload']['tmp_name'])) {
            if (!in_array($_FILES['upload']['type'], $extension)) {
                $error['type_err'] = "This file type is not accepted";
            } elseif ($_FILES['upload']['size'] > $default_size) {
                $error['size_err'] = "File size is too large. Maximum allowed size is " . $default_size;
            } else {
                // Generate a unique filename to prevent overwriting
                $filename = uniqid() . '_' . str_replace(" ", "_", $_FILES['upload']['name']);
                $destination = "../business_certificate/" . $filename;

                // Check if the destination directory exists, if not, create it
                if (!file_exists("../business_certificate/")) {
                    mkdir("../business_certificate/", 0777, true);
                }

                // Move the uploaded file to the destination directory
                if (!move_uploaded_file($_FILES['upload']['tmp_name'], $destination)) {
                    $error['upload_err'] = "File not successfully uploaded";
                }
            }
        } else {
            $error['upload_err'] = "No file uploaded";
        }
    }

    // If there are no errors, proceed with database insertion
    if(empty($error)) {
        //Check if the email the user provider already exist in our db
        $select = mysqli_query($db, "SELECT email FROM merchant WHERE email = '".$mail."'")
        or die(mysqli_error($db));

     if(mysqli_num_rows($select) == 1){
        $msg = "This email already exist. Please provide another";
        header("location: merchant_index.php?msg=$msg");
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
        // echo "<h3>Registration successful. You are now a Clothify Merchant</h3>";
     }
    
    }


}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell on Clothify</title>
    <style>
        /* General Styles */
body {
  font-family: sans-serif; /* Use a generic sans-serif for wider browser compatibility */
  background-color: #f5f5f5;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh; /* Use min-height for better responsiveness */
}

.container {
  background-color: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Updated shadow for a softer look */
  padding: 30px;
  width: 400px; /* Increased width for better form field sizes on some screens */
  max-width: 100%; /* Added max-width for responsiveness on smaller screens */
}

h2 {
  color: #333;
  margin-bottom: 20px;
  text-align: center; /* Center align headings for better structure */
}

.container p {
  color: #666;
  margin-bottom: 15px;
  text-align: center; 
}

.container a {
  color: #28a745; /* Green color for links */
  text-decoration: none;
}

.container a:hover {
  text-decoration: underline;
}

/* Form Styles */
form {
  display: flex;
  flex-direction: column; /* Stack form elements vertically */
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="number"],
textarea {
  width: 100%;
  margin-bottom: 15px;
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-sizing: border-box;
  outline: none; /* Remove default outline for a cleaner look */
}

textarea {
  resize: vertical; /* Allow users to resize the textarea */
}

input[type="submit"] {
  width: 100%;
  margin-top: 20px; /* Increased margin for better spacing */
  padding: 15px;
  border: none;
  border-radius: 5px;
  background-color: #28a745; /* Green color for Clothify branding? */
  color: #fff;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.2s ease-in-out;
}

input[type="submit"]:hover {
  background-color: #218c3f;
}

.err {
  color: #dc3545; /* Red with a slight hue change */
  font-weight: bold;
  margin-top: 5px;
  display: block;
  text-align: left;
  font-size: 0.8rem; /* Reduced font size for error messages */
}

.upload-text {
  font-weight: bold;
  text-align: left;
  margin-bottom: 10px;
}

.rice {
  color: #28a745; /* Green color for Clothify branding? */
  text-decoration: none;
}
    </style>
</head>

<body>
    <div class="container">
        <h2>Welcome to Clothify</h2>
        <p>Sell on Clothify for a Rewarding Sale Experience</p>
        <p>Please Sign Up to Register</p>
        <p>Already a Clothify Merchant? <a href="merchant_login.php" class="rice">Please Sign In</a></p>

        <form action="" method="post" enctype="multipart/form-data">
            <?php
            // Display success message if applicable
            if (isset($insert) && $insert) {
                echo "<h4 style='color: green;'>Details Successfully Captured</h4>";
            }
            ?>

            
            <span class="err"><?php if (isset($error['email_err'])) echo $error['email_err'] ?></span>
            <input type="email" name="email" placeholder="Email">

            <span class="err"><?php if (isset($error['fname_err'])) echo $error['fname_err'] ?></span>
            <input type="text" name="fname" placeholder="Firstname">

            <span class="err"><?php if (isset($error['lname_err'])) echo $error['lname_err'] ?></span>
            <input type="text" name="lname" placeholder="Lastname">

            <span class="err"><?php if (isset($error['password_err'])) echo $error['password_err'] ?></span>
            <input type="password" name="password" placeholder="Password">

            <span class="err"><?php if (isset($error['bname_err'])) echo $error['bname_err'] ?></span>
            <input type="text" name="bname" placeholder="Businessname">

            <span class="err"><?php if (isset($error['bid_err'])) echo $error['bid_err'] ?></span>
            <input type="number" name="bid" placeholder="Business ID">

            <span class="err"><?php if (isset($error['desc_err'])) echo $error['desc_err'] ?></span>
            <textarea name="description" placeholder="Describe your business in detail"></textarea>
            

            <div class="upload-text">
                <label for="upload">Upload your CAC Business Certificate</label>
                <input type="file" name="upload" id="upload">
                <span class="err"><?php if (isset($error['type_err'])) echo $error['type_err'] ?></span>
                <span class="err"><?php if (isset($error['size_err'])) echo $error['size_err'] ?></span>
                <span class="err"><?php if (isset($error['upload_err'])) echo $error['upload_err'] ?></span>
            </div>

            <input type="submit" name="signup" value="Sign Up">
        </form>
    </div>
</body>

</html>