<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/product.css">
    <title>::E-COMMERCE::</title>
</head>
<body>
<header>
    <nav id="main-nav">
        <div class="nav-top">
            <a href="index.php" class="logo-container"><img src="img/logo.svg" class="logo" alt="Website Logo"></a>
            <form class="search-form">
                <input type="search" name="search" placeholder="Search for products..." aria-label="Search">
                <button type="submit" name="submit">Search</button>
            </form>
            <div class="links">
                <a href="merchant/merchant_login.php" class="links1">Sell On <img src="img/icon/icons8-store-50.png" alt="" width="16px"></a>
                <a href="customer/app.php" class="links1">Account <img src="img/icon/user-solid.svg" alt="" width="15px"></a>
            </div>
            <div class="hamburger-menu" aria-label="Toggle menu" role="button" tabindex="0">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        
        <div class="nav-bottom">
            <ul class="category-menu">
                <li><a href="index.php" class="li1">Home</a></li>
                <li class="dropdown">
                    <div class="dropdown-container">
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
                    <div class="dropdown-container">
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
                    <div class="dropdown-container">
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
                    <div class="dropdown-container">
                        <a href="women.php" class="li1">Women Fashion</a>
                        <div class="dropdown-content">
                            <div class="li2">
                                <a href="women.php">WOMEN FASHION</a>
                                <a href="women.php">Shoes</a>
                                <a href="women.php">Clothing</a>
                                <a href="women.php">Accessories</a>
                            </div>
                        </div>
                    </div>       
                </li>
                <li class="dropdown">
                    <div class="dropdown-container">
                        <a href="perfume.php" class="li1">Perfumes</a>
                        <div class="dropdown-content">
                            <div class="li2">
                                <a href="perfume.php">PERFUMES</a>
                                <a href="perfume.php">Male Cologne</a>
                                <a href="perfume.php">Female Cologne</a>
                                <a href="perfume.php">Children Cologne</a>
                            </div>
                        </div>
                    </div>       
                </li>
                <li class="dropdown">
                    <div class="dropdown-container">
                        <a href="children.php" class="li1">Children Fashion</a>
                    </div>       
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay"></div>

<!-- Mobile Menu -->
<div class="mobile-menu">
    <div class="mobile-header">
        <h3>Menu</h3>
        <div class="close-mobile-menu" aria-label="Close menu"></div>
    </div>
    <form class="search-form">
        <input type="search" name="search" placeholder="Search for products..." aria-label="Search">
        <button type="submit" name="submit">Search</button>
    </form>
    
    <div class="links">
        <a href="merchant/merchant_login.php" class="links1">Sell On <img src="img/icon/store.svg" alt="" width="15px"></a>
        <a href="customer/app.php" class="links1">Account <img src="img/icon/user-solid.svg" alt="" width="15px"></a>
    </div>
    
    <ul class="category-menu">
        <li><a href="index.php" class="li1">Home</a></li>
        <li class="dropdown">
            <div class="dropdown-container">
                <a href="men.php" class="li1">Men Wears</a>
                <span class="dropdown-toggle" aria-label="Toggle dropdown"></span>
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
                    <div>
                        <a href="men.php">SPORT WEARS</a>
                        <a href="men.php">Men Jersey</a>
                        <a href="men.php">Women Jersey</a>
                    </div>
                </div>
            </div>
        </li>
        <li class="dropdown">
            <div class="dropdown-container">
                <a href="shoe.php" class="li1">Shoes</a>
                <span class="dropdown-toggle" aria-label="Toggle dropdown"></span>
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
            <div class="dropdown-container">
                <a href="accessories.php" class="li1">Accessories</a>
                <span class="dropdown-toggle" aria-label="Toggle dropdown"></span>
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
            <div class="dropdown-container">
                <a href="women.php" class="li1">Women Fashion</a>
                <span class="dropdown-toggle" aria-label="Toggle dropdown"></span>
                <div class="dropdown-content">
                    <div class="li2">
                        <a href="women.php">WOMEN FASHION</a>
                        <a href="women.php">Shoes</a>
                        <a href="women.php">Clothing</a>
                        <a href="women.php">Accessories</a>
                    </div>
                </div>
            </div>       
        </li>
        <li class="dropdown">
            <div class="dropdown-container">
                <a href="perfume.php" class="li1">Perfumes</a>
                <span class="dropdown-toggle" aria-label="Toggle dropdown"></span>
                <div class="dropdown-content">
                    <div class="li2">
                        <a href="perfume.php">PERFUMES</a>
                        <a href="perfume.php">Male Cologne</a>
                        <a href="perfume.php">Female Cologne</a>
                        <a href="perfume.php">Children Cologne</a>
                    </div>
                </div>
            </div>       
        </li>
        <li class="dropdown">
            <div class="dropdown-container">
                <a href="children.php" class="li1">Children Fashion</a>
            </div>       
        </li>
    </ul>
</div>

<script src="js/main.js"></script>