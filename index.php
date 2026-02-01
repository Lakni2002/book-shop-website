
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lucky One childrens' bookshop website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Boxicons -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <!-- CSS File -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="#" class="logo">
            <img src="image/IMG_6940.JPG" alt="">
        </a>
        <!-- menu icon -->
        <i class='bx bxs-food-menu' id="menu-icon"></i>

        <!-- Navigation Links -->
        <ul class="navbar">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#books">Books</a></li>
            <li><a href="#customers">Customers</a></li>
            <li><a href="#login">Login</a></li> <!-- Login button added -->
        </ul>

        <!-- Icons -->
        <div class="header-icon">
           <a href="cart.php"><i class='bx bxs-cart-alt'></i></a>
            <i class='bx bx-search-alt' id="search-icon"></i>
        </div>

        <!-- Search box -->
        <div class="search-box">
            <input type="search" placeholder="Search Here.......">
        </div>
    </header>

    <!-- Home Section -->
    <section class="home" id="home">
        <div class="home-text">
            <h1>LUCKY ONE</h1>
            <p>Find the perfect story books <br> for your child</p>
            <a href="#" class="btn">Shop Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-img">
            <img src="image/IMG_6915.JPG" alt="">
        </div>
        <div class="about-text">
            <h2>ABOUT US</h2>
            <p>“Reading maketh a full man” ...</p>
            <p>Our goal at LUCKY ONE ...</p>
        </div>
    </section>

    <!-- Books Section -->
    <section class="books" id="books">
        <div class="heading">
            <h2>Our Popular Story Books</h2>
        </div>
        <div class="books-container">
            <!-- Book boxes -->
            <div class="box">
                <img src="image/IMG_6916.JPG" alt="">
                <h3>The Secret Life Of Birds</h3>
                <div class="content"><span>Rs.350/=</span></div>
               <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="The Secret Life Of Birds">
                    <input type="hidden" name="price" value="350">
                    <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
            <div class="box">
                <img src="image/IMG_6917.JPG" alt="">
                <h3>Toofus</h3>
                <div class="content"><span>Rs.250/=</span></div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="The Secret Life Of Birds">
                    <input type="hidden" name="price" value="350">
                   <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
            <div class="box">
                <img src="image/IMG_6923.JPG" alt="">
                <h3>Buffy</h3>
                <div class="content"><span>Rs.400/=</span></div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="The Secret Life Of Birds">
                    <input type="hidden" name="price" value="350">
                    <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
            <div class="box">
                <img src="image/IMG_6922.JPG" alt="">
                <h3>Little Red Riding Hood</h3>
                <div class="content"><span>Rs.200/=</span></div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="Little Red Riding Hood">
                    <input type="hidden" name="price" value="200">
                   <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
            <div class="box">
                <img src="image/IMG_6918.JPG" alt="">
                <h3>Thumbelina</h3>
                <div class="content"><span>Rs.250/=</span></div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="Thumbelina">
                    <input type="hidden" name="price" value="250">
                    <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
            <div class="box">
                <img src="image/IMG_6925.JPG" alt="">
                <h3>The Enormous Crocodile</h3>
                <div class="content"><span>Rs.350/=</span></div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="book" value="The Enormous Crocodile">
                    <input type="hidden" name="price" value="350">
                    <button type="submit" class="cart-button">Add to Cart</button>
                </form>

            </div>
        </div>
    </section>

    <!-- Customers Section -->
    <section class="customers" id="customers">
        <div class="heading"><h2>OUR CUSTOMERS</h2></div>
        <div class="customers-container">
            <div class="box"><p>Children's story books in this store are very good...</p><h2>Kumari Ranasingha</h2></div>
            <div class="box"><p>I bought children's story books from this shop...</p><h2>Ruchira Disanayake</h2></div>
            <div class="box"><p>Children's story books in this store are very good...</p><h2>Raveen Rubasinghe</h2></div>
        </div>
    </section>

    <!-- Login Section -->
    <section class="login" id="login" style="padding: 60px 20px; background: #f5f5f5;">
    <div style="max-width: 400px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center;">Login to Your Account</h2>
        <form action="login.php" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required style="width: 100%; padding: 10px; margin: 10px 0;">
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required style="width: 100%; padding: 10px; margin: 10px 0;">
            
            <button type="submit" style="width: 100%; padding: 10px; background-color: #ff6347; color: white; border: none; border-radius: 5px;">Login</button>
        </form>

        <!-- Sign Up Button -->
        <div style="text-align: center; margin-top: 15px;">
            <p>Don't have an account?</p>
            <a href="signup.php" style="display: inline-block; padding: 10px 20px; background-color: #6c63ff; color: white; text-decoration: none; border-radius: 5px;">Sign Up</a>
        </div>
    </div>
</section>


    <!-- Footer Section -->
    <section class="footer">
        <div class="footer-box">
            <h3>Storybook Shop</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            <div class="social">
                <a href="#"><i class='bx bxl-facebook-circle'></i></a>
                <a href="#"><i class='bx bxl-twitter'></i></a>
                <a href="#"><i class='bx bxl-instagram-alt'></i></a>
            </div>
        </div>
        <div class="footer-box">
            <h3>Support</h3>
            <li><a href="#">Books</a></li>
            <li><a href="#">Help and Support</a></li>
            <li><a href="#">Return Policy</a></li>
            <li><a href="#">Terms of Use</a></li>
            <li><a href="#">Products</a></li>
        </div>
        <div class="footer-box">
            <h3>View Guides</h3>
            <li><a href="#">Features</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="#">Blog Post</a></li>
            <li><a href="#">Our Branches</a></li>
        </div>
        <div class="footer-box">
            <h3>Contact</h3>
            <div class="contact">
                <span><i class='bx bx-map'></i> 30, Malambe, Valivita Road</span>
                <span><i class='bx bxs-phone-call'></i> 075 234 9876</span>
                <span><i class='bx bxs-envelope'></i> Luckyone@gmail.com</span>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>
