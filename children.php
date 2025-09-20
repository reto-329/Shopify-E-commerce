<?php
session_start();

$db = mysqli_connect("localhost", "root", "", "ecommerce") or die(mysqli_error($db));

$category_id = "6";

// Fetch products based on the specified category_id
$fetch = mysqli_query($db, "SELECT * FROM product WHERE category_id = '$category_id'") or die(mysqli_error($db));

?>

<?php include 'header.php'; ?>

<section class="product-section">
    <h3 class="collection">CHILDREN FASHION</h3>

    <div class="product-main">
        <?php while ($result = mysqli_fetch_array($fetch)) { ?>
            <div class="product-card">
                <img src="product_images/<?php echo $result['product_image']; ?>" alt="<?php echo $result['product_name']; ?>">
                <h3>₦<?php echo number_format($result['price']); ?></h3>
                <h3><?php echo $result['product_name']; ?></h3>
                <p><?php echo $result['product_desc']; ?></p>
                <div>
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1">
                </div>
                <div class="product-btn-container">
                    <a href="customer/app.php" class="add-btn">ADD TO CART</a>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
<?php include 'footer.php'; ?>
