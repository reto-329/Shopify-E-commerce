<?php
session_start();

$db = mysqli_connect("localhost", "root", "", "ecommerce") or die(mysqli_error($db));

$error_message = null;
$success_message = null; // Initialize success message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $previous_password = isset($_POST["previous_password"]) ? $_POST["previous_password"] : "";
    $new_password = isset($_POST["new_password"]) ? $_POST["new_password"] : ""; // Get new password

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {

        $sql = "SELECT * FROM customer WHERE email='" . $email . "';";
        $result = mysqli_query($db, $sql);

        if (mysqli_num_rows($result) == 0) {
            $error_message = "The email address is not registered in our system.";
        } else {
            $row = mysqli_fetch_assoc($result);

            if ($previous_password !== $row['password']) {
                $error_message = "The previous password is incorrect.";
            } else {

                // Check if new password is empty before updating
                if (empty($new_password)) {
                    $error_message = "Please enter a new password.";
                } else {

                    $sql = "UPDATE customer SET password='" . $new_password . "' WHERE email='" . $email . "';";

                    // // Update password with hashed new password
                    // $hashed_password = password_hash($new_password, PASSWORD_DEFAULT); // Hash new password
                    // $sql = "UPDATE customer SET password='" . $hashed_password . "' WHERE email='" . $email . "';";

                    if (mysqli_query($db, $sql)) {
                        $success_message = "Details successfully captured."; // Set success message
                    } else {
                        $error_message = "There was an error updating your password. Please try again later.";
                    }
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>:: RESET PASSWORD ::</title>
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

        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px black;
            padding: 30px;
            position: relative; /* Added to enable positioning of success message */
        }

        .success-message {
            color: green;
            margin-bottom: 20px;
            font-size: 20px;
            position: absolute; /* Positioning at the top */
            top: 0; /* Positioning at the top */
            left: 0; /* Positioning at the top */
            width: 100%; /* Make it stretch full width */
            text-align: center; /* Center the text */
            padding: 10px 0; /* Add some padding */
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 10px;
        }

        input[type="submit"] {
            width: 100%;
            height: 40px;
            background-color: grey;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        h4 {
            font-weight: bolder;
        }

        .error-message {
            color: red;
            margin-bottom: 10px;
        }

        .em {
            font-weight: bold;
        }

        .kee {
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if ($success_message) : ?>
            <p class="success-message"><?php echo $success_message; ?></p>
        <?php endif; ?>
        <h4>Reset your password</h4>
        <p class="kee">We will send you an email to reset your password.</p>
        <?php if ($error_message) : ?>
            <p class="error-message"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form action="" method="post">
            <p class="em">Email</p>
            <input type="email" name="email">
            <p class="em">Enter your Previous Password</p>
            <input type="password" name="previous_password">
            <p class="em">Enter your New Password</p>
            <input type="password" name="new_password">
            <br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
</body>

</html>