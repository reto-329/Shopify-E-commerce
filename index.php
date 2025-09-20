<?php include 'header.php'; ?>
<section class="hero-section">
    <div class="slideshow-container">
        <!-- Slides -->
        <div class="mySlides fade">
          <img src="img/new_ARRIVAL_1.webp" alt="New Arrivals Showcase 1">
          <div class="caption"></div>
        </div>
      
        <div class="mySlides fade">
          <img src="img/new_ARRIVAL_2.webp" alt="New Arrivals Showcase 2">
          <div class="caption"></div>
        </div>

        <div class="mySlides fade">
            <img src="img/new_ARRIVAL_4.jpg" alt="New Arrivals Showcase 3">
            <div class="caption"></div>
        </div>
      
        <div class="mySlides fade">
          <img src="img/new_ARRIVAL_3.webp" alt="New Arrivals Showcase 4">
          <div class="caption"></div>
        </div>
      
        <!-- Dot container -->
        <div class="dot-container">
          <span class="dot" onclick="currentSlide(1)" aria-label="Slide 1"></span>
          <span class="dot" onclick="currentSlide(2)" aria-label="Slide 2"></span>
          <span class="dot" onclick="currentSlide(3)" aria-label="Slide 3"></span>
          <span class="dot" onclick="currentSlide(4)" aria-label="Slide 4"></span>
        </div>
    </div>
</section>
<section class="featured-collection">
    <div class="section-container">
        <h2 class="collection-title">Featured collection</h2>

        <div class="collection-grid">
            <div class="collection-item">
                <a href="shoe.php" class="collection-link">
                    <div class="collection-image">
                        <img src="img/shoes.jpg" alt="Shoes Collection" class="category-img">
                        <div class="overlay"></div>
                    </div>
                    <h3>Shoes</h3>
                </a>
            </div>

            <div class="collection-item">
                <a href="perfume.php" class="collection-link">
                    <div class="collection-image">
                        <img src="img/perfumes.jpg" alt="Perfumes Collection" class="category-img">
                        <div class="overlay"></div>
                    </div>
                    <h3>Perfumes</h3>
                </a>
            </div>
            
            <div class="collection-item">
                <a href="men.php" class="collection-link">
                    <div class="collection-image">
                        <img src="img/clothing.jpg" alt="Clothing Collection" class="category-img">
                        <div class="overlay"></div>
                    </div>
                    <h3>Clothings</h3>
                </a>
            </div>
            
            <div class="collection-item">
                <a href="accessories.php" class="collection-link">
                    <div class="collection-image">
                        <img src="img/accessories.jpg" alt="Accessories Collection" class="category-img">
                        <div class="overlay"></div>
                    </div>
                    <h3>Accessories</h3>
                </a>
            </div>
        </div>

        <!-- Online Shopping Banner - Already has proper margins -->
        <div class="online-shopping-banner">
            <div class="online-banner-content">
                <h2>Shop Online With Ease</h2>
                <p>Browse our extensive collection from the comfort of your home. With secure payment options and fast delivery, online shopping has never been easier.</p>
                <a href="#" class="shop-now-btn">EXPLORE NOW</a>
            </div>
            <div class="online-banner-image">
                <img src="/placeholder.svg?height=350&width=500" alt="Online Shopping Experience">
            </div>
        </div>

        <!-- Shop Now Banner - Already has proper margins -->
        <div class="shop-now-banner">
            <div class="shop-now-content">
                <h2>New Season Arrivals</h2>
                <p>Discover the latest trends and styles for this season. Limited time offers available.</p>
                <button class="shop-now-btn">SHOP NOW</button>
            </div>
        </div>

        <!-- Info Banner - Already has proper margins -->
        <div class="info-banner">
            <div class="info-item">
                <div class="info-icon">
                    <img src="img/icon/whatsapp-128-svgrepo-com.svg" alt="" width="30px" style="filter: brightness(0) invert(1);">
                </div>
                <div class="info-text">
                    <strong>WHATSAPP</strong>
                    +234 813 619 2100
                </div>
            </div>
            <div class="vertical-line"></div>
            <div class="info-item">
                <div class="info-icon">
                    <img src="img/icon/delivery-svgrepo-com.svg" alt="" width="47px" style="filter: brightness(0) invert(1);">
                </div>
                <div class="info-text">
                    <strong>PAY ON DELIVERY</strong>
                    Nationwide Cash on Delivery
                </div>
            </div>
        </div>
    </div>
</section>
<section class="map-section">
    <div class="section-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d126866.35736028019!2d3.4504703999999995!3d6.4487424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sng!4v1688719774878!5m2!1sen!2sng" 
        width="100%" 
        height="450"
        style="border:0; padding: 5px;" 
        allowfullscreen="true" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        title="Store Location Map">
        </iframe>
    </div>
</section>
<?php include 'footer.php'; ?>

