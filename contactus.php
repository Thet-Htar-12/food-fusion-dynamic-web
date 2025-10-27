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
            <a href="aboutus.php">About Us</a>
            <a href="recipecollection.php">Recipe Collection</a>
            <a href="communitycookbook.php">Community CookBook</a>
            <a href="culinaryres.php">Culinary Resources</a>
            <a href="educationalres.php">Educational Resources</a>
            <a class="active" href="contactus.php">Contact Us</a>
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

    <section class="contact">
        <h1>Connect with Us</h1>
        <p>Have a question, suggestion, or just want to say hello, feel free to reach out.<br> 
            Fill out the form below or email us, and we'll get back to you as soon as possible.</p>

        <div class="contactcontainer">
            <div class="leftcontact">
                <h3>Send your Message Here</h3>
                <form method="POST" action="contact.php">
                    <div class="messagerow">
                        <div class="messagecol">
                            <label>First Name</label>
                            <input type="text" name="fname" placeholder="Enter your first name" required>
                        </div>
                        <div class="messagecol">
                            <label>Last Name</label>
                            <input type="text" name="lname" placeholder="Enter your last name" required>
                        </div>
                    </div>

                    <div class="messagerow">
                        <div class="messagecol">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="example@gmail.com" required>
                        </div>
                        <div class="messagecol">
                            <label>Phone</label>
                            <input type="text" name="phone" placeholder="[+ country code] [area code] [xxx-xxx-xxx]" required>
                        </div>
                    </div>

                    <label>Message</label>
                    <textarea rows="5" name="message" placeholder="Write your message..." required></textarea>

                    <button type="submit">Send</button>

                </form>
            </div>
            <div class="rightcontact">
                <h3>Contact Info</h3>

                <table>
                    <tr>
                        <td><i class="fa-solid fa-envelope"></i> Email:</td>
                        <td>foodfusion@gmail.com</td>
                    </tr>

                    <tr>
                        <td><i class="fa-solid fa-phone"></i> Phone:</td>
                        <td>+95 091 234 5678</td>
                    </tr>

                    <tr>
                        <td><i class="fa-solid fa-location-dot"></i> Address:</td>
                        <td>No.1(A), AA Street, Ward 1, <br>
                        AA Township, AA City</td>
                    </tr>
                </table>

                <div class="socialicons">
                    <i class="fa-brands fa-facebook-f"></i>
                    <i class="fa-brands fa-x-twitter"></i>
                    <i class="fa-brands fa-instagram"></i>
                    <i class="fa-brands fa-linkedin"></i>
                </div>
            </div>
        </div>

        <div class="contactmap">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.3480311403923!2d96.13299817461481!3d16.80908191920833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb9b61c393d7%3A0xafbef56407ef91f!2sKMD%20College%20(Myae%20Ni%20Gone-Mahar%20Myine%20Campus)!5e0!3m2!1sen!2smm!4v1740040556099!5m2!1sen!2smm" 
                style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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