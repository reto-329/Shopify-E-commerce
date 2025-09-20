<?php

session_start();

unset($_SESSION['customer_id']);
unset($_SESSION['customer_email']);
unset($_SESSION['customer_firstname']);


header("location:app.php")

?>