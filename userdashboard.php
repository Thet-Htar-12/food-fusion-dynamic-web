<?php
include "connectdb.php";
include "fetchuser.php";
session_start();

if (isset($_COOKIE['email']) && strpos($_COOKIE['email'], 'admin') === 0) {
    header("Location: admindashboard.php");
    exit();
}

?>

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

    <section class="userdashboard">
        <div class="userprofile">
      
            <div class="profilemenu">
                <a href="homepage.php"><i class="fa-solid fa-house"></i> Home</a>
                <a href="userdashboard.php" class="active"><i class="fa-regular fa-user"></i> My Profile</a>
                <a href="myrecipes.php"><i class="fa-solid fa-utensils"></i> My Recipes</a>
                <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                <a href="changepassword.php"><i class="fa-solid fa-key"></i> Change Password</a>
            </div>

            
            <div class="profileinfo">
                <div class="welcomebox">
                    <h2>Welcome, <?php echo htmlspecialchars($_COOKIE['name']); ?></h2>
                    <p>Manage your profile and personal information.</p>
                </div>

                <div class="profilecol">
                  
                    <div class="profilerow">
                        <div class="profilepic">
                            <img src="<?php echo !empty($user['profile_picture']) ? $user['profile_picture'] : 'images/default_profile.jpg'; ?>" alt="Profile Picture">
                            <form class="picform" action="profileupdate.php" method="post" enctype="multipart/form-data">
                                <div class="file-input-wrapper">
                                    <label for="profile-picture" class="upload-btn">
                                        <i class="fa-solid fa-camera"></i> Change Photo
                                    </label>
                                    <input type="file" id="profile-picture" name="profile_picture" accept="image/*">
                                </div>
                                <button type="submit" class="save-btn">Save Changes</button>
                            </form>
                        </div>

                     
                        <div class="userinfo">
                            <?php 
                                if (isset($_SESSION['profile_update_message'])) {
                                echo '<div class="alert-message">' . $_SESSION['profile_update_message'] . '</div>';
                                unset($_SESSION['profile_update_message']);
                                }
                            ?>
                            
                            <form class="infoform" action="profileupdate.php" method="post">
                                <div class="form-group">
                                    <label for="fullname">Full Name</label>
                                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($_COOKIE['name']); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>Email</label>
                                    <div class="static-info"><?php echo htmlspecialchars($_COOKIE['email']); ?></div>
                                    <small>Contact admin to change email</small>
                                </div>
                                
                                <button type="submit" class="save-btn">Update Profile</button>
                            </form>
                        </div>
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