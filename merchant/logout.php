<?php

session_start();

unset($_SESSION['merchant_id']);
unset($_SESSION['brand_name']);

header("location:merchant_login.php")

?>