<?php
session_start();

// Establish database connection
include('../db/auth.php');
   authenticate();
   
if (!isset($_GET['id'])) {
    header("location:view-product.php");
}  else {
            $product_id = $_GET['id'];

            $query = mysqli_query($db, "DELETE FROM product WHERE product_id ='".$product_id."'");

            $msg = "Product with ID $customer_id has been successfully deleted";
            header("location:view-product.php?msg=$msg"); 
        }


?>
// else {
//     $product_id = $_GET['id'];

//     $query = mysqli_query($db, "DELETE FROM product WHERE product_id = '".$product_id."'");

//     if ($query) {
//         $msg = "Product with ID $product_id has been successfully deleted";
//     } else {
//         $msg = "Error deleting product with ID $product_id";
//     }
    
//     header("location:view-product.php?msg=" . urlencode($msg));
// }
