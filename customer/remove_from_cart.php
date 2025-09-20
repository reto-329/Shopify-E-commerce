<?php
session_start();

include("db/auth.php");
authenticate();

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // Remove the item from the cart
    $delete_query = "DELETE FROM cart WHERE product_id = $product_id";
    $delete_result = mysqli_query($db, $delete_query);

    if ($delete_result) {
        // Redirect back to the cart page after successful removal
        header("Location: cart.php");
        exit();
    } else {
        // Handle error, if any
        echo "Error: " . mysqli_error($db);
    }
}
?>