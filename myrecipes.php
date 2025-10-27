<?php
include "connectdb.php";
include "fetchuser.php";

$user_id = $_COOKIE['user_id'];

$query = "SELECT recipes.*, users.* 
          FROM recipes 
          INNER JOIN users ON recipes.user_id = users.user_id
          WHERE users.user_id = $user_id";

$query .= " ORDER BY recipe_id ASC";
$recipes = mysqli_query($conn, $query);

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

    <section class="userrecipe">
        <div class="userprofilerecipe">
        
            <div class="profilemenu">
                <a href="homepage.php"><i class="fa-solid fa-house"></i> Home</a>
                <a href="userdashboard.php"><i class="fa-regular fa-user"></i> My Profile</a>
                <a href="myrecipes.php" class="active"><i class="fa-solid fa-utensils"></i> My Recipes</a>
                <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                <a href="changepassword.php"><i class="fa-solid fa-key"></i> Change Password</a>
            </div>

           
            <div class="profileinfo">
                <div class="welcomebox">
                    <h2>Welcome, <?php echo htmlspecialchars($_COOKIE['name']); ?></h2>
                    <p>Manage your recipes and explore new dishes.</p>
                </div>

                <div class="myrecipecol">
                    <div class="recipe-header">
                        <h3>My Recipes</h3>
                        <a href="submitrecipe.php" class="add-recipe-btn">
                            <i class="fa-solid fa-plus"></i> Add New Recipe
                        </a>
                    </div>

                    <div class="profilerecipe">
                        <?php 
                        if ($recipes && mysqli_num_rows($recipes) > 0) {
                            while ($myrecipe = mysqli_fetch_array($recipes)) {
                                echo "
                                <div class='recipe-card'>
                                    <div class='recipe-image'>
                                        <img src='".(!empty($myrecipe['recipe_image']) ? $myrecipe['recipe_image'] : 'images/default-recipe.jpg')."' 
                                            alt='" . htmlspecialchars($myrecipe['recipe_title']) . "'>
                                        <div class='recipe-actions'>
                                            <a href='editrecipe.php?recipe_id=".$myrecipe['recipe_id']."' class='edit-btn'>
                                                <i class='fa-solid fa-pen-to-square'></i>
                                            </a>
                                            <a href='deleterecipe.php?recipe_id=".$myrecipe['recipe_id']."' 
                                            onclick='return confirm(\"Are you sure you want to delete this recipe?\");' 
                                            class='delete-btn'>
                                                <i class='fa-solid fa-trash'></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class='recipe-info'>
                                        <h4>" . htmlspecialchars($myrecipe['recipe_title']) . "</h4>
                                        
                                        <a href='recipedetails.php?id=".$myrecipe['recipe_id']."' class='view-btn'>View Recipe</a>
                                    </div>
                                </div>";
                            }
                        } else {
                            echo "<div class='no-recipes'>
                                    <i class='fa-solid fa-book-open'></i>
                                    <p>You haven't shared any recipes yet.</p>
                                    <a href='submitrecipe.php' class='add-recipe-btn'>Create Your First Recipe</a>
                                </div>";
                        }
                        ?>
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