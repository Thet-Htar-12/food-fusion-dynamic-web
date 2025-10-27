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

    <nav>
        <a href="#" class="logo"><img src="images/FoodFusionLogo.png" alt="Logo"></a>

        <div class="navmenu" id="navmenu">
            <a href="homepage.php">Home</a>
            <a href="aboutus.php">About Us</a>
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

    <section class="policy">

        <h4>Cookie Policy</h4>
        <p>This Cookie Policy explains how our FoodFusion uses cookies and similar technologies to enhance your experience on our website. 
            By using our website, you agree to the use of cookies as described in this policy.</p>

        <h2>1. What Are Cookies?</h2>
        <p>Cookies are small text files stored on your device when you visit a website. 
            They help us improve your browsing experience by remembering your preferences, analyzing site performance, and enabling 
            certain functionalities.</p>

        <h2>2. How We Use Cookies</h2>
        <p>We use cookies for the following purposes:
            Essential Cookies: Required for the website to function properly (e.g., user authentication, security).
            Performance Cookies: Help us understand how visitors use our website, so we can improve functionality.
            Functionality Cookies: Remember your preferences, such as language or display settings.
            Analytics Cookies: Collect anonymous data for insights into website traffic and user interactions.
            Advertising Cookies: May be used to deliver relevant advertisements based on your browsing behavior.</p>

        <h2>3. Third-Party Cookies</h2>
        <p>Some cookies on our website may be placed by third-party services, such as analytics providers (e.g., Google Analytics) 
            or embedded content (e.g., social media plugins). These third parties have their own cookie policies.</p>

        <h2>4. Managing Cookies</h2>
        <p>You can control and delete cookies through your browser settings. Most browsers allow you to:
            Block all cookies
            Delete existing cookies
            Receive notifications before a cookie is stored
            Note: Disabling cookies may affect website functionality and user experience.
        </p>

        <h2>5. Changes to This Policy</h2>
        <p>We may update this Cookie Policy from time to time. Any changes will be posted on this page with the updated date.</p>

        <h2>6. Contact Us</h2>
        <p>If you have any questions about this Cookie Policy, please contact us at <strong>foodfusion@gmail.com</strong>.</p>

        <a href="homepage.php"><i class="fa-solid fa-chevron-left"></i>Back to Home</a>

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