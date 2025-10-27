<?php 
include "connectdb.php";
include "fetchuser.php";

$sql = "SELECT * FROM cooking_events ORDER BY event_date ASC";
$result = $conn->query($sql);

$sql2 = "SELECT * FROM culinary_trends WHERE is_active = TRUE ORDER BY popularity DESC LIMIT 4";
$trends = $conn->query($sql2);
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
            <a class="active" href="homepage.php">Home</a>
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

    <div class="cookies">
        <div class="cookiestitle">
            <i class="fa-solid fa-cookie-bite"></i>
            <h2>Cookies Consent</h2>
        </div>

        <div class="cookiedata">
            <p>We use cookies to enhance your experience. By continuing to browse, you agree to our use of cookies.</p>
            <a href="cookiepolicy.php">Learn more.</a>
        </div>

        <div class="cookiebtns">
            <button class="cookiebtn" id="acceptbtn">Accept All</button>
            <button class="cookiebtn" id="rejectbtn">Reject All</button>
        </div>

    </div>

    <script>
        const cookieBox = document.querySelector(".cookies"),
        cookiebtns = document.querySelectorAll(".cookiebtn")

        const executeCode =() => {
            if(document.cookie.includes("codinglab")) return;
            cookieBox.classList.add("show");

            cookiebtns.forEach((cookiebtn) => {
                cookiebtn.addEventListener("click", () => {
                    cookieBox.classList.remove("show");

                    if(cookiebtn.id == "acceptbtn") {
                        document.cookie = "cookieBy = codinglab; max-age=" + 60 * 60 * 24 * 30;
                    }
                });
            });
        };
        window.addEventListener("load", executeCode)
    </script>
    
    <section class="home">
        <div class="homeslider">
            <div class="slider">

                <input type="radio" name="btnradio" id="radio1">
                <input type="radio" name="btnradio" id="radio2">
                <input type="radio" name="btnradio" id="radio3">

                <div class="slide first">
                    <div class="slidecontent">
                        <h1>Fusion Flavors, Endless Possibilities!</h1>
                        <p>Discover and share unique recipes that blend global flavors into mouthwatering creations. Your next favorite dish is just a click away!</p>
                        <a href="recipecollection.php" class="slidebtn">Explore Recipes</a>
                    </div>
                    <div class="slideimg">
                        <img src="images/FF7.png" alt="SlideImage">
                    </div>
                </div>

                <div class="slide">
                    <div class="slidecontent">
                        <h1>Share Your Fusion Creations</h1>
                        <p>Got a unique recipe? Upload it and be part of a community that loves blending flavors and cultures in the kitchen!</p>
                        <a href="communitycookbook.php" class="slidebtn">Share Your Recipe</a>
                    </div>
                    <div class="slideimg">
                        <img src="images/FF15.png" alt="SlideImage">
                    </div>
                </div>

                <div class="slide">
                    <div class="slidecontent">
                        <h1>Level Up Your Cooking Skills!</h1>
                        <p>Explore a treasure trove of downloadable recipe cards, cooking tutorials, and kitchen hacks to elevate your culinary game.</p>
                        <a href="culinaryres.php" class="slidebtn">Explore Resources</a>
                    </div>
                    <div class="slideimg">
                        <img src="images/FF6.png" alt="SlideImage">
                    </div>
                </div>

                <div class="autonavi">
                    <div class="btnauto1"></div>
                    <div class="btnauto2"></div>
                    <div class="btnauto3"></div>
                </div>

            </div>

            <div class="manualnavi">
                <label for="radio1" class="btnmanual"></label>
                <label for="radio2" class="btnmanual"></label>
                <label for="radio3" class="btnmanual"></label>
            </div>
        </div>
    </section>

    <script type="text/javascript">
        var counter = 1;
        setInterval(function(){
            document.getElementById('radio' + counter).checked=true;
            counter++;
            if(counter > 3){
                counter = 1;
            }
        }, 5000);
    </script>

    <section class="about">
        <h3 class="section-subtitle">Our Mission</h3>
        <h1 class="section-title">Discover the World Through Food</h1>

        <div class="section-row">
            <div class="section-img">
                <img src="images/FF1.jpg" alt="About FoodFusion">
            </div>
            <div class="section-text">
                <h3>Bringing Flavors Together, One Recipe at a Time</h3>
                <p>FoodFusion is a global recipe-sharing platform where food lovers come together to explore, create, and share diverse culinary traditions. 
                Whether you're a home cook or a seasoned chef, our collection of fusion and traditional recipes will inspire you to bring unique flavors to your kitchen. 
                Join us in celebrating the beauty of food from around the world!</p>
                <a href="aboutus.php" class="section-btn">Find Out More</a>
            </div>
        </div>
    </section>

    <section class="homecommunity">
        <h3 class="section-subtitle">Shared Flavors</h3>
        <h1 class="section-title">Our Community Cookbook</h1>

        <div class="section-row reverse">
            <div class="section-text">
                <h3>Recipes Created by Food Lovers Like You</h3>
                <p>The Community Cookbook is a variety of recipes shared by our vibrant community of food enthusiasts. 
                Discover hidden gems, family traditions, and creative fusions from cooks around the globe. 
                Contribute your own recipes and be part of this growing culinary treasury that celebrates diversity and creativity in the kitchen.</p>
                <a href="communitycookbook.php" class="section-btn">Learn More</a>
            </div>
            <div class="section-img">
                <img src="images/FF34.jpg" alt="Community Cookbook">
            </div>
        </div>
    </section>

    <section class="cookingevents">
        <h1>Explore Our Cooking Events</h1>
        <div class="carouselcontainer">
            <div class="eventscarousel">
                <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="eventbox">';
                                echo '<h3>' . htmlspecialchars($row["event_name"]) . '</h3>';
                                if (!empty($row["event_image"])) {
                                    echo '<img src="' . htmlspecialchars($row["event_image"]) . '" alt="' . htmlspecialchars($row["event_name"]) . '">';
                                }
                                echo '<p><strong>Date:</strong> ' . htmlspecialchars($row["event_date"]) . '</p>';
                                echo '<p><strong>Time:</strong> ' . htmlspecialchars($row["event_time"]) . '</p>';
                                echo '<p><strong>Location:</strong> ' . htmlspecialchars($row["location"]) . '</p>';
                                echo '<p><strong>Description:</strong> ' . nl2br(htmlspecialchars($row["event_description"])) . '</p>';
                                echo '<p><strong>Max Participants:</strong> ' . htmlspecialchars($row["max_participants"]) . '</p>';
                                if (isset($_COOKIE['user_id'])) {
                                    echo '<form method="post" action="joinevent.php" class="joinform">';
                                    echo '<input type="hidden" name="event_id" value="' . $row["event_id"] . '">';
                                    echo '<button type="submit" class="eventbtn">Join</button>';
                                    echo '</form>';
                                } else {
                                    echo '<button class="eventbtn" onclick="openpopup(\'popup2\')">Join</button>';
                                }
                            echo '</div>';
                        }
                        
                        $result->data_seek(0); 
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="eventbox">';
                                echo '<h3>' . htmlspecialchars($row["event_name"]) . '</h3>';
                                if (!empty($row["event_image"])) {
                                    echo '<img src="' . htmlspecialchars($row["event_image"]) . '" alt="' . htmlspecialchars($row["event_name"]) . '">';
                                }
                                echo '<p><strong>Date:</strong> ' . htmlspecialchars($row["event_date"]) . '</p>';
                                echo '<p><strong>Time:</strong> ' . htmlspecialchars($row["event_time"]) . '</p>';
                                echo '<p><strong>Location:</strong> ' . htmlspecialchars($row["location"]) . '</p>';
                                echo '<p><strong>Description:</strong> ' . nl2br(htmlspecialchars($row["event_description"])) . '</p>';
                                echo '<p><strong>Max Participants:</strong> ' . htmlspecialchars($row["max_participants"]) . '</p>';
                                if (isset($_COOKIE['user_id'])) {
                                    echo '<form method="post" action="joinevent.php" class="joinform">';
                                    echo '<input type="hidden" name="event_id" value="' . $row["event_id"] . '">';
                                    echo '<button type="submit" class="eventbtn">Join</button>';
                                    echo '</form>';
                                } else {
                                    echo '<button class="eventbtn" onclick="openpopup(\'popup2\')">Join</button>';
                                }
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No upcoming events found.</p>";
                    }
                    
                ?>
            </div>
        </div>
    </section>

    <div id="confirmPopup" class="confirmpopup">
        <div class="confirmcontainer">
            <p class="confirmmessage">Are you sure you want to join this event?</p>
            <form method="post" action="joinevent.php" id="confirmForm" class="confirmform">
                <input type="hidden" name="event_id" id="confirmEventId">
                <button type="submit" class="confirmbtn">Yes, Join</button>
                <button type="button" class="cancelbtn">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('confirmPopup').style.display = 'none';
            
            document.querySelectorAll('.joinform').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const eventId = this.querySelector('input[name="event_id"]').value;
                    document.getElementById('confirmEventId').value = eventId;
                    
                    document.getElementById('confirmPopup').style.display = 'flex';
                });
            });
            
            const confirmForm = document.getElementById('confirmForm');
            confirmForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                fetch('joinevent.php', {
                    method: 'POST',
                    body: new FormData(this) 
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(message => {
                    alert(message);
                    document.getElementById('confirmPopup').style.display = 'none';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error joining event. Please try again.');
                });
            });
            
            document.querySelector('.cancelbtn')?.addEventListener('click', function() {
                document.getElementById('confirmPopup').style.display = 'none';
            });
            
            document.getElementById('confirmPopup').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });
    </script>

    <section class="culinary-trends">
        <h1>Current Culinary Trends</h1>
        <div class="trends-container">
            <?php
                
                if ($trends->num_rows > 0) {
                    while($row = $trends->fetch_assoc()) {
                        echo '<div class="trend-card">';
                        if (!empty($row["trend_image"])) {
                            echo '<div class="trend-image" style="background-image: url(' . htmlspecialchars($row["trend_image"]) . ')"></div>';
                        } else {
                            echo '<div class="trend-image no-image"></div>';
                        }
                        echo '<div class="trend-content">';
                        echo '<h3>' . htmlspecialchars($row["trend_name"]) . '</h3>';
                        echo '<div class="popularity">';
                        echo '<span class="trendstars">';
                        
                        $stars = min(5, max(1, round($row["popularity"] / 20)));
                        echo str_repeat('<span class="fa fa-star checked"></span>', $stars) . str_repeat('<span class="fa fa-star"></span>', 5 - $stars);
                        echo '</span>';
                        echo '</div>';
                        echo '<p>' . nl2br(htmlspecialchars($row["trend_description"])) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p class="no-trends">No current culinary trends found. Check back soon!</p>';
                }
                
            ?>
        </div>
    </section>


    <?php
        $conn->close();
    ?>

    <section class="category">
        <h1>Cook Your Way Through Every Category</h1>
        <div class="categorycontainer">
            <div class="categorybox">
                <img src="images/FF8.png" alt="MainCourses">
                <h3>Main Courses</h3>
                <p>Satisfying and flavorful dishes, from comforting classics to bold fusion recipes.</p>
            </div>

            <div class="categorybox">
                <img src="images/FF9.png" alt="Appetizers&Starters">
                <h3>Appetizers & Starters</h3>
                <p>Kick off your meal with delicious small bites, soups, and light snacks from around the world.</p>
            </div>

            <div class="categorybox">
                <img src="images/FF10.png" alt="Drinks&Beverages">
                <h3>Drinks & Beverages</h3>
                <p>Refreshing drinks, smoothies, teas, and cocktails to complement any meal.</p>
            </div>

            <div class="categorybox">
                <img src="images/FF11.png" alt="Desserts&Sweets">
                <h3>Desserts & Sweets</h3>
                <p>Indulge in sweet treats, from rich cakes to traditional delights and fusion desserts.</p>
            </div>
        </div>
    </section>

    <section class="featured-recipes">
        <div class="featured-container">
            <h2 class="featured-title">Featured Recipes</h2>
            <p class="featured-subtitle">Discover our newest culinary creations</p>
            
            <div class="recipecontainer">
                <?php
                include "connectdb.php";
                $featured_query = "SELECT r.*, u.name 
                                FROM recipes r 
                                JOIN users u ON r.user_id = u.user_id 
                                ORDER BY r.created_at DESC 
                                LIMIT 4";
                $featured_recipes = mysqli_query($conn, $featured_query);
                
                if ($featured_recipes && mysqli_num_rows($featured_recipes) > 0) {
                    while ($recipe = mysqli_fetch_array($featured_recipes)) {
                        echo "
                        <a href='recipedetails.php?id={$recipe['recipe_id']}' class='recipecard'>
                            <div class='recipeimagecontainer'>
                                <img src='{$recipe['recipe_image']}' alt='{$recipe['recipe_title']}' class='recipeimage'>
                                <div class='recipe-badge'>New</div>
                            </div>
                            <div class='recipecolinfo'>
                                <h4>{$recipe['recipe_title']}</h4>
                                <p class='detailrecipe'>{$recipe['recipe_description']}</p>
                                <h5 class='detailrecipe'>By: {$recipe['name']}</h5>
                            </div>
                        </a>";
                    }
                } else {
                    echo "<p class='norecipes'>No featured recipes found.</p>";
                }
                ?>
            </div>
            
            <div class="view-all-container">
                <a href="recipecollection.php" class="view-all-button">View All Recipes <i class="fas fa-arrow-right"></i></a>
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