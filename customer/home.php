<?php

session_start();

include("db/auth.php");
authenticate();




//'BELOW WE CREATE SHORTHAND FOR OUR SESSION VARIABLES

$cid=$_SESSION["customer_id"];
$customer_email= $_SESSION["customer_email"];
$customer_firstname =$_SESSION["customer_firstname"];

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::HOME::</title>
    <style type="text/css">
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box; /* Ensure padding and border are included in the element's total width and height */
    font-family: 'Courier New', Courier, monospace;
}

body {
            overflow-x: hidden; /* Hide horizontal overflow */
        }


        
#nav1 {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    background-color: #fff;
    color: #000;
    font-family: 'Courier New', Courier, monospace;
}

#nav1 .logo {
    width: 90px;
    height: auto;
}

#nav1 form {
    margin-right: 20px;
    font-family: 'Courier New', Courier, monospace;
}

#nav1 input[type="search"] {
    padding: 10px;
    border-radius: 6px;
    border: 2px solid grey;
    outline: none;
    width: 400px;
    font-size: 16px;
    background-color: #f1f1f1;
    transition: width 0.3s ease-in-out;
}

#nav1 input[type="search"]::placeholder {
    font-family: 'Courier New', Courier, monospace;
}


#nav1 input[type="search"]:focus {
    width: 500px;
}

#nav1 input[type="submit"] {
    padding: 11px 20px;
    background-color: lightgrey;
    color: black;
    border: 2px solid grey;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
    font-family: 'Courier New', Courier, monospace;
}
   
#nav1 input[type="submit"]:hover {
    background-color: #0056b3;
}

#nav1 .links {
    display: flex;
    align-items: center;    
}

#nav1 .links a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    margin-left: 20px;
}
        
#nav1 .links a:hover {
    color: #555;
}





/* NAV 2 EDIT */

.nav2{
    font-family: 'Courier New', Courier, monospace;
    position: -webkit-sticky; /* For Safari */
    position: sticky;
    top: 0; /* Stick to the top of the viewport */
    background-color: #ffffff; /* Background color of the sticky element */
    z-index: 1000; /* Ensure the sticky element appears above other content */
}

 
/* Dropdown Button */ 
.dropdown {
    position: relative;
    display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
    z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
    color: black;
    padding: 12px 20px;
    text-decoration: none;
    display: block;
    font-size: 12px;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {
    background-color: #f1f1f1;
}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
    display: flex;
}

.dropdown:hover .li2{
    display: block;
}

#nav2 ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

#nav2 ul li {
    display: inline-block;
} 

.li1  {
    text-decoration: none;
    color: #333;
    font-weight: bolder;
    margin-left: 30px;
}


header {
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

#nav2{
    position: -webkit-sticky; /* For Safari */
    position: sticky;
    top: 0; /* Stick to the top of the viewport */
    background-color: #ffffff; /* Background color of the sticky element */
    padding: 10px;
    z-index: 1000; /* Ensure the sticky element appears above other content */
}



/* SLIDESHOW EDIT */

/* Styles for the slideshow container */
.slideshow-container {
    max-width: 100%;
    position: relative;
    margin: auto;
    /*overflow: hidden;*/ /* Hide any overflow */

}

/* Styles for the slides */
.mySlides {
    display: none;
    width: 100%;
}

/* Style for the next/previous buttons */
.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: 0.6s ease;
    border-radius: 0 3px 3px 0;
    background-color: rgba(0, 0, 0, 0.5);
}

/* Position the "next" button to the right */
.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

/* Position the "prev" button to the left */
.prev {
    left: 0;
}

/* Style for the dots/bullets */
.dot-container {
    position: absolute;
    bottom: 20px;
    width: 100%;
    text-align: center;
}

.dot {
    cursor: pointer;
    height: 15px;
    width: 15px;
    margin: 0 5px;
    background-color: rgba(0, 0, 0, 0.3); /* Transparent background */
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
}

/* Active dot */
.active {
    background-color: rgba(0, 0, 0, 0.8); /* Darker color for active dot */
}

/* Caption text */
.caption {
    color: #f2f2f2;
    font-size: 15px;
    padding: 8px 12px;
    position: absolute;
    bottom: 8px;
    width: 100%;
    text-align: center;
}













/* Featured collection section */


.collection{

    font-size: 25px;
    font-weight: 510;
    text-align: center;
    padding: 20px;
    border-bottom: 2px dotted lightgray;
}



/* footer-section */

.footer-section{
    padding: 30px;
    background-color: #0056b3;
    display: flex;
    color: #fff;
}

.newsletter{
    padding: 50px 50px;
}

.newsletter h3{
    font-size: larger;
}

.newsletter p{
    font-size: small;
    padding-top: 10px;
    font-family: Georgia;
    line-height: 1.2;
    letter-spacing: 1px;
}

.footer-section form{
    margin-top: 40px;
    margin-left: 100px;
    color: #fff;
}

.footer-section input[type="email"] {
    padding: 15px;
    font-family: Georgia;
    border: none;
    outline: none;
    width: 300px;
    font-size: 14px;
    color: white;
    background-color: #0056b3;
    
}

.footer-section input[type="email"]::placeholder {
    color: white;
}

.footer-section input[type="submit"] {
    padding: 11px 20px;
    background-color: #0056b3;
    font-family: Georgia;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 15px;
}

.form-div{
    border-bottom: 1px solid white;
}
   






.footer-div{
    display: flex;
   justify-content: space-around;    
    border-bottom: 2px dashed lightgray;
    padding-bottom: 20px;
    margin-top: 30px;
    margin-bottom: 30px;
}

.footer-link {
    text-decoration: none;
    color: #000;
    padding-top: 10px;
    font-family: Georgia;
    line-height: 1.2;
    font-size: 15px;
    letter-spacing: 1px; 
}

.footer-div h3{
    padding-top: 20px;
    padding-bottom: 10px;
    font-family: Georgia;
}

.footer-div p{
    color: #000;
    font-family: Georgia;
    line-height: 1.2;
    font-size: 15px;
    letter-spacing: 1px;    
}




.socials{
    margin-top: 30px;
    margin-left: 80px;
    margin-bottom: 10px;
    display: flex;
}

.socials p{
    padding-right: 20px;
}

.copy{
    margin-left: 80px;
    font-weight: 500;
    color: #000;
    padding-top: 10px;
    font-family: Georgia;
    line-height: 1.2;
    font-size: 12px;
    letter-spacing: 1px; 
}




@media only screen and (max-width: 800px) {
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box; /* Ensure padding and border are included in the element's total width and height */
    font-family: 'Courier New', Courier, monospace;
}

body {
            overflow-x: hidden; /* Hide horizontal overflow */
        }

    /* Adjustments for smaller screens */
     #nav1 {
        flex-direction: column;
        align-items: center;
    }

    #nav1 .logo {
        margin-bottom: 10px;
    }

    #nav1 form {
        margin: 10px 0;
    }

    #nav1 input[type="search"] {
        width: 100%;
    }

    #nav1 input[type="submit"] {
        margin-top: 10px;
        width: 100%;
    }

    #nav1 input[type="search"]:focus {
        width: 100%;
    }

    .links {
        margin-top: 20px;
    }

    .li1 {
        margin: 0 10px;
    }



    /* FOOTER */

    .footer-section {
        flex-direction: column;
        align-items: center;
    }

    .newsletter {
        margin-bottom: 20px;
        text-align: center;
    }

    .form-div {
        margin-left: 0;
        margin-right: 60px;
    }

    .footer-div {
        display: grid;
        align-items: center;
    }

    .socials {
        margin-left: 0;
        justify-content: center;
    }

    .copy {
        margin-left: 0;
        text-align: center;
    }
}

@media only screen and (max-width: 628px) {
    /* Further adjustments for smaller screens */

    #nav1 {
        flex-direction: column;
        align-items: center;
    }

    #nav1 .logo {
        margin-bottom: 10px;
    }

    #nav1 form {
        margin: 10px 0;
    }

    #nav1 input[type="search"] {
        width: 100%;
    }

    #nav1 input[type="submit"] {
        margin-top: 10px;
        width: 100%;
    }

    #nav1 input[type="search"]:focus {
        width: 100%;
    }

    .links {
        margin-top: 20px;
    }

    .li1 {
        margin: 0 4px;
    }





    /* FOOTER */
   .footer-section {
        flex-direction: column;
        align-items: center;
    }

    .newsletter {
        margin-bottom: 20px;
        text-align: center;
    }

    .form-div {
        margin-left: 0;
    }

    .footer-div {
        flex-direction: column;
        align-items: center;
    }

    .socials {
        margin-left: 0;
        justify-content: center;
    }

    .copy {
        margin-left: 0;
        text-align: center;
    }
}

@media only screen and (max-width: 615px) {
    

   
}
    </style>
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
                <a href="app.php" class="links1">Account <img src="img/icon/user-solid.svg" width="15px"></a>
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


    <section>
        <div class="slideshow-container">

            <!-- Slides -->
            <div class="mySlides fade">
              <img src="img/new_ARRIVAL_1.webp" style="width:100%">
              <div class="caption"></div>
            </div>
          
            <div class="mySlides fade">
              <img src="img/new_ARRIVAL_2.webp" style="width:100%">
              <div class="caption"></div>
            </div>

            <div class="mySlides fade">
                <img src="img/new_ARRIVAL_4.jpg" style="width:100%" height="490px">
                <div class="caption"></div>
              </div>
          
            <div class="mySlides fade">
              <img src="img/new_ARRIVAL_3.webp" style="width:100%" height="490px">
              <div class="caption"></div>
            </div>
          
            <!-- Navigation buttons -->
            <!-- <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
            <a class="next" onclick="plusSlides(1)">&#10095;</a> -->
          
            <!-- Dot container -->
            <div class="dot-container">
              <span class="dot" onclick="currentSlide(1)"></span>
              <span class="dot" onclick="currentSlide(2)"></span>
              <span class="dot" onclick="currentSlide(3)"></span>
              <span class="dot" onclick="currentSlide(4)"></span>
            </div>
        </div>
        
        <script>
            let slideIndex = 0;
            showSlides();
          
            function showSlides() {
              let i;
              const slides = document.getElementsByClassName("mySlides");
              const dots = document.getElementsByClassName("dot");
              for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
              }
              slideIndex++;
              if (slideIndex > slides.length) {slideIndex = 1}
              for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active", "");
              }
              slides[slideIndex-1].style.display = "block";
              dots[slideIndex-1].className += " active";
              setTimeout(showSlides, 5000); // Change image every 5 seconds
            }
          
            function plusSlides(n) {
              slideIndex += n;
              const slides = document.getElementsByClassName("mySlides");
              if (slideIndex > slides.length) { slideIndex = 1 }
              if (slideIndex < 1) { slideIndex = slides.length }
              for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
              }
              slides[slideIndex-1].style.display = "block";
            }
          
            function currentSlide(n) {
              slideIndex = n;
              const slides = document.getElementsByClassName("mySlides");
              if (slideIndex > slides.length) { slideIndex = slides.length }
              if (slideIndex < 1) { slideIndex = 1 }
              for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
              }
              slides[slideIndex-1].style.display = "block";
            }
          </script>
        
    </section>
    
    <section >
        <!-- <h3 class="collection">MEN WEARS</h3>

        <div class="circle">
            <div class="circle1">
                <a href=""><div class="circle-div a"></div></a>
                <a href=""><h3>Shoes</h3></a>
            </div>

            <div class="circle1">
                <a href=""><div class="circle-div b"></div></a>
                <a href=""><h3>Perfumes</h3></a>
            </div>
            
            <div class="circle1">
                <a href=""><div class="circle-div c"></div></a>
                <a href=""><h3>Clothings</h3></a>
            </div>
            
            <div class="circle1">
                <a href=""><div class="circle-div d"></div></a>
                <a href=""><h3>Accessories</h3></a>
            </div>
            
        </div> -->
        

        
            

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