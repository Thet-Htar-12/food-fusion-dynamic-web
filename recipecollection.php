<?php
include "connectdb.php";
include "fetchuser.php";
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
            <a class="active"  href="recipecollection.php">Recipe Collection</a>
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

    <section class="recipes">
        <div class="recipesheader">
            <h1>Recipe Collection</h1>
            <p>Explore a world of flavors with our diverse collection of delicious recipes, from savory classics to sweet indulgences, all crafted to inspire your next culinary adventure.</p>
        </div>

        <form action="" method="GET" class="recipefilters">
            <div class="filtergroup">
                <select name="cuisine" class="filterselect">
                    <option value="">Select Cuisine</option>
                    <?php
                        $cuisine = mysqli_query($conn, "SELECT DISTINCT cuisine_type FROM recipes ORDER BY cuisine_type ASC");
                        while($c = mysqli_fetch_array($cuisine)) {
                            echo "<option value='{$c['cuisine_type']}' " . (isset($_GET['cuisine']) && $_GET['cuisine'] == $c['cuisine_type'] ? "selected" : "") . ">{$c['cuisine_type']}</option>";
                        }
                    ?>
                </select>
            </div>

            <div class="filtergroup">
                <select name="difficulty" class="filterselect">
                    <option value="">Select Difficulty Level</option>
                    <?php
                        $difficulty = mysqli_query($conn, "SELECT DISTINCT difficulty FROM recipes ORDER BY difficulty ASC");
                        while($d = mysqli_fetch_array($difficulty)) {
                            echo "<option value='{$d['difficulty']}' " . (isset($_GET['difficulty']) && $_GET['difficulty'] == $d['difficulty'] ? "selected" : "") . ">{$d['difficulty']}</option>";
                        }
                    ?>
                </select>
            </div>

            <div class="filtergroup">
                <select name="dietary" class="filterselect">
                    <option value="">Select Dietary Preference</option>
                    <?php
                        $dietary = mysqli_query($conn, "SELECT DISTINCT dietary_preference FROM recipes ORDER BY dietary_preference ASC");
                        while($p = mysqli_fetch_array($dietary)) {
                            echo "<option value='{$p['dietary_preference']}' " . (isset($_GET['dietary']) && $_GET['dietary'] == $p['dietary_preference'] ? "selected" : "") . ">{$p['dietary_preference']}</option>";
                        }
                    ?>
                </select>
            </div>

            <div class="filterbuttons">
                <button type="submit" name="submit" class="filterbtn">Filter</button>
                <button type="button" onclick="clearFilters()" class="filterbtn">Clear</button>
            </div>
        </form>

        <script>
            function toggleDetails(id) {
                var details = document.getElementById(id);
                if (details.style.display === "none") {
                    details.style.display = "block";
                } else {
                    details.style.display = "none";
                }
            }

            function clearFilters() {
                window.location.href = window.location.pathname;
            }
        </script>

        <div class="recipecontainer">
            <?php
                include ('connectdb.php');

                $query = "SELECT recipes.*, users.name 
                        FROM recipes 
                        INNER JOIN users ON recipes.user_id = users.user_id";
                $conditions = [];

                if (!empty($_GET['cuisine'])) {
                    $conditions[] = "cuisine_type = '" . mysqli_real_escape_string($conn, $_GET['cuisine']) . "'";
                }
                if (!empty($_GET['difficulty'])) {
                    $conditions[] = "difficulty = '" . mysqli_real_escape_string($conn, $_GET['difficulty']) . "'";
                }
                if (!empty($_GET['dietary'])) {
                    $conditions[] = "dietary_preference = '" . mysqli_real_escape_string($conn, $_GET['dietary']) . "'";
                }

                if (count($conditions) > 0) {
                    $query .= " WHERE " . implode(" AND ", $conditions);
                }

                $query .= " ORDER BY recipe_id ASC";
                $recipes = mysqli_query($conn, $query);

                if ($recipes && mysqli_num_rows($recipes) > 0) {
                    while ($dish = mysqli_fetch_array($recipes)) {
                        echo "
                            <a href='recipedetails.php? id={$dish['recipe_id']}' class='recipecard'>
                                <div class='recipeimagecontainer'>
                                    <img src='{$dish['recipe_image']}' alt='{$dish['recipe_title']}' class='recipeimage'>
                                </div>
                                <div class='recipecolinfo'>
                                    <h4>{$dish['recipe_title']}</h4>
                                    <p class='detailrecipe'>{$dish['recipe_description']}</p>
                                    <h5 class='detailrecipe'>By: {$dish['name']}</h5>
                                </div>
                            </a>";
                    }
                } else {
                    echo "<p class='norecipes'>No recipes found.</p>";
                }
            ?>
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