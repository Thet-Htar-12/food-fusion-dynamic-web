<?php include "fetchuser.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>
<body>
<?php include "popups.php"; ?>
    <nav>
        <a href="#" class="logo"><img src="images/FoodFusionLogo.png" alt="Logo"></a>

        <div class="navmenu" id="navmenu">
            <a href="homepage.php">Home</a>
            <a class="active" href="aboutus.php">About Us</a>
            <a href="recipecollection.php">Recipe Collection</a>
            <a href="communitycookbook.php">Community CookBook</a>
            <a href="culinaryres.php">Culinary Resources</a>
            <a href="educationalres.php">Educational Resources</a>
            <a href="contactus.php">Contact Us</a>
        </div>

        <div class="navicon">
            <i class="fa-solid fa-bars" id="menubar"></i>

            <?php if(isset($_COOKIE['email'])) { ?>
                <div class="navprofile">
                    <a class="profileicon" href="userdashboard.php">
                        <img src="<?php echo !empty($user['profile_picture']) ? $user['profile_picture'] : 'images/default_profile.jpg'; ?>" alt="Profile Picture">
                    </a>
                    <div class="btnlogout">
                        <a href="logout.php">Logout</a>
                    </div>
            </div>
            <?php } else { ?>
                <a class="joinbtn" href="#" onclick="openpopup('popup1')">Join Us</a>
            <?php } ?>
        </div>
    </nav>

    <script>
        const menubar = document.getElementById('menubar');
        const navmenu = document.getElementById('navmenu');

        menubar.addEventListener('click', () => {
            navmenu.classList.toggle('active');
        });
    </script>

    <section class="aboutus">
        <div class="aboutcontainer">
            <div class="aboutusrow">
                <h1>Who are we?</h1>
                <p>Discover the heart of FoodFusion — a community where food lovers come together to share, explore, and 
                    celebrate flavors from around the world.</p>
                <img src="images/FF32.jpg" alt="AboutUsImage">
            </div>

            <div class="aboutusrow1">
                <p><b>Our Journey</b></p>
                <h2>The Story of FoodFusion</h2>
                <p>FoodFusion was born from a passion for exploring diverse flavors and bringing people together through the love of cooking. 
                    Our journey started with a simple idea: to create a space where food enthusiasts from all backgrounds can share, discover, 
                    and celebrate recipes from around the world. Our mission is to inspire creativity in the kitchen, connect people through 
                    shared recipes, and celebrate the joy of cooking.</p>
            </div>

            <div class="aboutusrow2">
                <div class="aboutuscol">
                    <img src="images/FF3.webp" alt="AboutUsImage1">
                </div>
                <div class="aboutuscol">
                    <i class="fa-solid fa-lightbulb"></i>
                    <h3>Our Inspiration</h3>
                    <p>At FoodFusion, we believe that food is more than just sustenance — it's a bridge between cultures, a way to express creativity, 
                        and a means to create lasting memories. Whether you're an experienced chef or a home cook experimenting with new dishes, 
                        our platform is here to inspire and connect food lovers worldwide. </p>
                </div>
            </div>

            <div class="aboutusrow2">
                <div class="aboutuscol">
                    <i class="fa-solid fa-bell-concierge"></i>
                    <h3>What We Offer</h3>
                    <p>FoodFusion is more than just a recipe platform — it's a space for culinary exploration and community. 
                        From our <b>Community Cookbook</b> to our <b>Recipe Collection</b>, <b>Culinary Resources</b>, and 
                        <b>Educational Resources</b> we provide a space for creativity, learning, 
                        and connection. Whether you're a seasoned chef or a home cook, FoodFusion is here to inspire your culinary journey—one 
                        recipe at a time!</p>
                </div>
                <div class="aboutuscol">
                    <img src="images/FF4.jpg" alt="AboutUsImage2">
                </div>
            </div>

            <div class="aboutusrow2">
                <div class="aboutuscol">
                    <img src="images/FF2.webp" alt="AboutUsImage3">
                </div>
                <div class="aboutuscol">
                    <i class="fa-solid fa-handshake-simple"></i>
                    <h3>Join the Journey</h3>
                    <p>Our platform is designed to connect a global community of food lovers. It's a community built around the love of cooking and cultural exchange. 
                        We invite you to explore new flavors, share your favorite recipes, and connect with fellow food enthusiasts. 
                        Whether you're here to learn, create, or simply enjoy delicious food, your journey starts with us. 
                        <b>Join FoodFusion today and be part of a global celebration of culinary creativity! </b></p>
                </div>
            </div>
        </div>
    </section>

    <section class="team">
        <div class="teamcontainer">
            <h1>Meet the Team Behind <span>FoodFusion</span></h1>
            <p class="introtext">
                At <strong>FoodFusion</strong>, we believe that great food starts with passionate people. Our dedicated team of culinary experts, tech enthusiasts, and food lovers work tirelessly to bring you the best recipes, cooking tips, and food inspiration.
            </p>

            <div class="teamgrid">
                <div class="teammember">
                    <div class="memberimg">
                        <img src="images/maria.png" alt="Chef Maria Rodriguez">
                    </div>
                    <h3>Chef Maria Rodriguez</h3>
                    <p class="role">Co-Founder & Head Chef</p>
                    <p class="bio">With over 15 years of experience in global cuisines, Maria brings creativity and authenticity to every recipe.</p>
                    <div class="teamsocial">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="teammember">
                    <div class="memberimg">
                        <img src="images/david.png" alt="David Chen">
                    </div>
                    <h3>David Chen</h3>
                    <p class="role">Co-Founder & Tech Lead</p>
                    <p class="bio">A foodie and tech geek, David built FoodFusion’s platform to connect food lovers with amazing recipes.</p>
                    <div class="teamsocial">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="teammember">
                    <div class="memberimg">
                        <img src="images/sophie.png" alt="Sophie Williams">
                    </div>
                    <h3>Sophie Williams</h3>
                    <p class="role">Nutritionist & Wellness Expert</p>
                    <p class="bio">Ensures every recipe is not only delicious but also balanced and nutritious.</p>
                    <div class="teamsocial">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="teammember">
                    <div class="memberimg">
                        <img src="images/jamal.png" alt="Jamal Patel">
                    </div>
                    <h3>Jamal Patel</h3>
                    <p class="role">Food Photographer & Stylist</p>
                    <p class="bio">Jamal's stunning food photography makes every dish look irresistible.</p>
                    <div class="teamsocial">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footrow">
            <div class="footcol">
                <a href="#" class="footlogo"><img src="images/FoodFusionLogo.png" alt="Logo"></a>
                <p class="foottext">Discover unique recipes, share your own, and explore the best fusion dishes from around the world. Join our community and be part of a global food adventure!</p>
            </div>
            <div class="footcol">
                <h3>Links <div class="underline"></div> </h3>
                <ul>
                    <li><a href="cookiepolicy.php">Policy</a></li>
                    <li><a href="culinaryres.php">Culinary</a></li>
                    <li><a href="educationalres.php">Education</a></li>
                    <li><a href="contactus.php">Contact</a></li>
                </ul>
            </div>
            <div class="footcol">
                <h3>Links <div class="underline"></div> </h3>
                <ul>
                    <li><a href="homepage.php">Home</a></li>
                    <li><a href="aboutus.php">About Us</a></li>
                    <li><a href="recipecollection.php">Recipes</a></li>
                    <li><a href="communitycookbook.php">Community</a></li>
                </ul>
            </div>
            <div class="footcol">
                <h3>Follow Us On <div class="underline"></div> </h3>
                <div class="socialicon">
                    <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.twitter.com/"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/"><i class="fa-brands fa-linkedin"></i></a>
                </div>
            </div>
		</div>
        <hr>
        <p class="copyright">FoodFusion &copy; 2025 All Rights Reserved</p>
    </footer>
</body>
</html>