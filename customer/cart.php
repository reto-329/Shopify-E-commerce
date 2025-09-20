<?php

session_start();

include("db/auth.php");
authenticate();

//'BELOW WE CREATE SHORTHAND FOR OUR SESSION VARIABLES

$cid = $_SESSION["customer_id"];
$customer_email = $_SESSION["customer_email"];
$customer_firstname = $_SESSION["customer_firstname"];

// Fetch products from the cart
$fetch = mysqli_query($db, "SELECT * FROM cart WHERE customer_id = '$cid'") or die(mysqli_error($db));

// Check if cart is empty
$cart_empty = mysqli_num_rows($fetch) == 0;


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="product.css">
    <title>::CART::</title>
    

</head>
<body>

    <header>
        <nav id="nav1">
            <a href="home.php"><img src="img/logo.svg" class="logo"></a>
    
            <form>
                <input type="search" name="search" placeholder="Search">
                <input type="submit" name="submit" value="Search">
            </form>
    
            <div class="links">
                <a href="customer/app.php" class="links1">Account <img src="img/icon/user-solid.svg" width="15px"></a>
                <a href="logout.php" class="links1">Logout <img src="img/icon/right-from-bracket-solid.svg" width="15px"></a>
                <a href="cart.php" class="links1">Cart <img src="img/icon/cart-plus-solid.svg" width="15px"></a>
            </div>
        </nav>
    </header>

    <section class="nav2">
        <nav id="nav2">
            <div>
                <ul>
                    <li><a href="home.php" class="li1">Home</a></li>
                    <li class="dropdown">
                        <div>
                            <a href="men.php" class="li1">Men Wears</a>
                            <div class="dropdown-content">
                                <div>
                                    <a href="men.php">FASHION WEARS</a>
                                    <a href="men.php">Shirts</a>
                                    <a href="men.php">Polo Shirts</a>
                                    <a href="men.php">T-Shirts</a>
                                    <a href="men.php">Sweat Shirts</a>
                                    <a href="men.php">Track Suits</a>
                                    <a href="men.php">Jackets</a>
                                </div>
                                <div>
                                    <a href="men.php">TROUSERS</a>
                                    <a href="men.php">Jeans</a>
                                    <a href="men.php">Chinos</a>
                                    <a href="men.php">Sweat Pants & Joggers</a>
                                    <a href="men.php">Shorts</a>
                                </div>
                                <div class="dropdown-content2">
                                    <a href="men.php">SPORT WEARS</a>
                                    <a href="men.php">Men Jersey</a>
                                    <a href="men.php">Women Jersey</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <div>
                            <a href="shoe.php" class="li1">Shoes</a>
                            <div class="dropdown-content">
                                <div>
                                    <a href="shoe.php">CASUAL SHOES</a>
                                    <a href="shoe.php">Sneakers</a>
                                    <a href="shoe.php">Loafers & Moccasins</a>
                                    <a href="shoe.php">Casual Boots</a>
                                </div>
                                <div>
                                    <a href="shoe.php">FORMAL SHOES</a>
                                    <a href="shoe.php">Oxfords & Lace-Up</a>
                                    <a href="shoe.php">Brogues</a>
                                    <a href="shoe.php">Formal Boots</a>
                                </div>
                                <div>
                                    <a href="shoe.php">SLIPPERS & SANDALS</a>
                                    <a href="shoe.php">Slippers</a>
                                    <a href="shoe.php">Sandals</a>
                                </div> 
                            </div>
                        </div>                      
                    </li>
                    <li class="dropdown">
                        <div>
                            <a href="accessories.php" class="li1">Accessories</a>
                            <div class="dropdown-content">
                                <div>
                                    <a href="accessories.php">UNISEX ACCESSORIES</a>
                                    <a href="accessories.php">Socks</a>
                                    <a href="accessories.php">Bracelets</a>
                                    <a href="accessories.php">Male Bags</a>
                                    <a href="accessories.php">Belt & Wallets</a>
                                    <a href="accessories.php">Phone Casing</a>
                                    <a href="accessories.php">Phone Ring and Fan</a>
                                    <a href="accessories.php">Laptop Bags and Sleeves</a>
                                </div>
                                <div>
                                    <a href="accessories.php">WATCHES</a>
                                    <a href="accessories.php">Men Watches</a>
                                    <a href="accessories.php">Women Watches</a>
                                </div>
                                <div>
                                    <a href="accessories.php">FRAGRANCES</a>
                                    <a href="accessories.php">Men Cologne</a>
                                    <a href="accessories.php">Women Cologne</a>
                                    <a href="accessories.php">SUNGLASSES</a>
                                    <a href="accessories.php">Square Glasses</a>
                                    <a href="accessories.php">Oblong Glasses</a>
                                    <a href="accessories.php">Oval Glasses</a>
                                </div>
                            </div>
                        </div>                   
                    </li>
                    <li class="dropdown">
                        <div>
                            <a href="women.php" class="li1">Women Fashion</a>
                            <div class="dropdown-content li2">
                                <a href="women.php">Shoes</a>
                                <a href="women.php">Clothing</a>
                                <a href="women.php">Accessories</a>
                            </div>
                        </div>       
                    </li>

                    <li class="dropdown">
                        <div>
                            <a href="perfume.php" class="li1">Perfumes</a>
                            <div class="dropdown-content li2">
                                <a href="perfume.php">Male Cologne</a>
                                <a href="perfume.php">Female Cologne</a>
                                <a href="perfume.php">Children Cologne</a>
                            </div>
                        </div>       
                    </li>

                    <li class="dropdown">
                        <div>
                            <a href="children.php" class="li1">Children Fashion</a>
                            </div>
                        </div>       
                    </li>
                </ul>
            </div>
        </nav>
    </section>

    <section>
        <?php echo "<h4 class=\"log\">Logged in user: $customer_firstname</h4>"; ?>
        <marquee>
            <h3>Welcome!!! You are now logged in</h3>
        </marquee>
    <hr>
    
    </section>
    
    <section >
         <h3 class="collection">CART <img src="img/icon/cart-plus-solid.svg" width="20px"></h3>

        

    <!-- <h2>Products in Category: </h2> -->


<div class="small-container cart-page">
    <?php if ($cart_empty): ?>
        <p class="empty-cart-message" style=";" >CART IS EMPTY</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th style="text-align: left; padding: 10px;">Product</th>
                <th style="text-align: center; padding: 10px;">Quantity</th>
                <th style="text-align: right; padding: 10px;">Subtotal</th>
            </tr>
            <?php
            $totalItems = 0;
            $totalPrice = 0;
            while ($result = mysqli_fetch_array($fetch)) {
                $subtotal = $result['price'] * $result['quantity'];
                $totalItems += $result['quantity'];
                $totalPrice += $subtotal;
            ?>
                <tr>
                    <td style="padding: 10px;">
                        <div class="cart-info" style="display: flex; align-items: center;">
                            <img src="../product_images/<?php echo $result['product_image']; ?>" width="90px" style="border-radius: 5px;">
                            <div style="padding-left: 10px;">
                                <p style="font-weight: bold; margin: 0;"><?php echo $result['product_name']; ?></p>
                                <small style="color: #555;">Price: ₦<?php echo $result['price']; ?></small>
                                <a href="remove_from_cart.php?id=<?php echo $result['product_id']; ?>" style="color: #FF5733; text-decoration: none; margin-left: 10px;">Remove</a>
                            </div>
                        </div>
                    </td>
                    <td style="text-align: center; padding: 10px;"><?php echo $result['quantity']; ?></td>
                    <td style="text-align: right; padding: 10px;">₦ <?php echo $subtotal; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php endif; ?>
</div>

<?php if (!$cart_empty): ?>
    <div class="total" style="margin-top: 20px; text-align: right;">
        <table>
            <tr>
                <td style="padding: 5px;">Total Items:</td>
                <td style="padding: 5px;"><?php echo $totalItems; ?></td>
            </tr>
            <tr>
                <td style="padding: 5px;">Total Price:</td>
                <td style="padding: 5px;">₦<?php echo $totalPrice; ?></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 10px;"><button id="checkout-btn" style="background-color: #FF5733; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Proceed to Checkout</button></td>
            </tr>
        </table>
    </div>
<?php endif; ?>
    </section>

    

    <section class="footer-section">
        <div class="newsletter">
            <h3>Subscribe to our newsletter</h3>
            <p>Signup for our newsletter to stay up to date on sales and events.<br>
                Chat with us on Whatapp; +2348136192100 or Call on +2348187420956
            </p>
        </div>

        <div >
            <form class="form-div">
                <input type="email" name="email" placeholder="Enter Your Email Address">
                <input type="submit" name="join" value="Join">   
            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-div">
            <div>
                <h3>EXPLORE</h3> 
                <a href="" class="footer-link">Terms of Service</a><br><br>
                <a href="" class="footer-link">Privacy Policy</a><br><br>
                <a href="" class="footer-link">Shipping Policy</a><br><br>
                <a href="" class="footer-link">Refund and Return Policy</a>
        
            </div>
            
            <div>
                
                <h3>EXPLORE</h3>
                <a href="" class="footer-link">Search</a><br><br>
                <a href="" class="footer-link">Contact us</a><br><br>
                <a href="" class="footer-link">News</a>
    
            </div>

            <div>
                <h3>ABOUT</h3>
                <p>We provide you with the best fashion products ranging from<br> Clothing, Shoes, 
                    Wristwatches, Sunglasses, Colognes, Accessories and<br> much more
                </p>
            </div>
        </div>

        <div class="socials">
            <p><a href=""><img src="img/icon/facebook-f.svg" width="9px" ></a></p>
            <p><a href=""><img src="img/icon/x-twitter.svg" width="15px"></a></p>
            <p><a href=""><img src="img/icon/pinterest-p.svg" width="11px"></a></p>
            <p><a href=""><img src="img/icon/tumblr.svg" width="9px"></a></p>
            <p><a href=""><img src="img/icon/youtube.svg" width="15px"></a></p>
            <p><a href=""><img src="img/icon/instagram.svg" width="15px"></a></p>
            <p><a href=""><img src="img/icon/square-snapchat.svg" width="15px"></a></p>
            <p><a href=""><img src="img/icon/tiktok.svg" width="15px"></a></p>
        </div>

        <div class="copy"> <h4>&copy 2024 POWERED BY RETO TECH</h4></div>
    </footer>

    

</body>
</html>