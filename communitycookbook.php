<?php 
include 'connectdb.php';
include "fetchuser.php";

$sql = "SELECT recipes.*, users.name,
           COALESCE(AVG(ratings.rating_value), 0) AS average_rating
        FROM recipes
        LEFT JOIN ratings ON recipes.recipe_id = ratings.recipe_id
        JOIN users ON recipes.user_id = users.user_id
        GROUP BY recipes.recipe_id
        ORDER BY recipes.created_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Fusion</title>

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
            <a class="active" href="communitycookbook.php">Community CookBook</a>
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

    <section class="community">
        <h1>Our Community Cookbook</h1>
        <p>Share & Discover Recipes! Encourage users to contribute their recipes and explore others.</p>

        <?php if(isset($_COOKIE['user_id'])){?>
            <div class="rsubmitbtn"><a href="submitrecipe.php"><i class="fa-solid fa-plus"></i> Share Your Recipe</a></div>
            <?php } else{ ?>
        <p>Please <a href="#" onclick="openpopup('popup2')" >login</a> to submit your recipe.</p>
        <?php } ?>
        
    </section>

    <div class="cookbookheading">
        <h1>Explore Our Latest Recipes</h1>
    </div>

    <section class="cookbook">
        <div class="CBcontainer">
            <div class="comcookbook">
                <?php
                    $count = 0; 
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $hiddenRecipe = $count >= 2 ? "hidden" : ""; 
                            
                            echo "<div class='cookbookrecipe $hiddenRecipe' id='recipe-{$row['recipe_id']}' data-recipe-id='{$row['recipe_id']}'>
                                    <h2>{$row['recipe_title']}</h2>
                                    <p><b>By:</b> {$row['name']}</p>";

                                    $avgRating = isset($row['average_rating']) ? round($row['average_rating'], 1) : 0;
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($avgRating)) {
                                                // Full star
                                            echo "<i class='fas fa-star star selected'></i>";
                                        } elseif ($i == ceil($avgRating) && $avgRating != floor($avgRating)) {
                                                // Half star
                                            echo "<i class='fas fa-star-half-alt star selected'></i>";
                                        } else {
                                                // Empty star
                                            echo "<i class='fas fa-star star'></i>";
                                        }
                                    }
                                    echo " <span class='avg-rating'>" . number_format($avgRating, 1) . "</span>";

                                    echo "<div class='cookbookcontent'>";
                                        echo "<img src='{$row['recipe_image']}' alt='{$row['recipe_title']}'>
                                        <p><b>Description:</b> {$row['recipe_description']}</p>
                                        <p><b>Difficulty Level:</b> {$row['difficulty']}</p>
                                        <p><b>Dietary Preference:</b> {$row['dietary_preference']}</p>
                                        <p><b>Ingredients:</b><br> " . nl2br($row['ingredients']) . "</p>
                                        <p><b>Instructions:</b><br> " . nl2br($row['instructions']) . "</p>";

                                        if (!empty($row['recipe_video'])) {
                                            $url = $row['recipe_video'];
                                            
                                            
                                            if (strpos($url, 'https://www.youtube.com/embed/') === 0) {
                                                
                                                $parts = explode('/embed/', $url);
                                                if (count($parts) > 1) {
                                                    $videoId = $parts[1];
                                                   
                                                    $videoId = strtok($videoId, '?');
                                                    
                                                    if (preg_match('/^[a-zA-Z0-9_-]+$/', $videoId)) {
                                                        $embedUrl = "https://www.youtube.com/embed/$videoId";
                                                        echo "<p class='hiddenVideoLink'>Watch Recipe Video: <br>$embedUrl</p>";
                                                        echo "<iframe class='cookbookiframe' src='$embedUrl' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen></iframe>";
                                                    } else {
                                                        echo "<p class='video-error'>Error: Invalid YouTube video ID in embed link</p>";
                                                    }
                                                } else {
                                                    echo "<p class='video-error'>Error: Invalid YouTube embed URL format</p>";
                                                }
                                            } else {
                                                echo "<p class='video-error'>Error: Only YouTube embed links are allowed (format: https://www.youtube.com/embed/VIDEO_ID)</p>";
                                            }
                                        }
                                    echo "</div>";

                                    
                                    echo "<div class='cookbookprint'>
                                        <button onclick='window.print()' class='cookbookpdfbtn'><i class='fa-solid fa-print'></i> Print</button>
                                    <div>";

                                    echo "<div class='cookbookcomment'>

                                        <div class='starrating'>
                                            <form method='POST' action='ratingsubmit.php' onsubmit='submitRating(event);'>

                                                <input type='hidden' name='recipe_id' value='{$row['recipe_id']}'>
                                                <input type='hidden' name='rating' class='selectedRating' data-recipe-id='{$row['recipe_id']}' value=''>

                                                <p>Rate this Recipe</p>
                                                <div class='stars'>
                                                    <i class='fa-solid fa-star' data-value='1'></i>
                                                    <i class='fa-solid fa-star' data-value='2'></i>
                                                    <i class='fa-solid fa-star' data-value='3'></i>
                                                    <i class='fa-solid fa-star' data-value='4'></i>
                                                    <i class='fa-solid fa-star' data-value='5'></i>
                                                </div>";

                                                if (isset($_COOKIE['user_id'])) { 
                                                    echo "<button class='ratingbtn' type='submit'>Submit</button>";
                                                } else { 
                                                    echo "<button type='button' class='ratingbtn' onclick=\"openpopup('popup2')\">Submit</button>";
                                                } 

                                            echo "</form>
                                        </div>

                                        <div class='cookbookcommentform'> 

                                            <h3>Leave your comment here</h3>

                                            <form class='cookbookform' action='commentsubmit.php' method='POST' id='comment-form'>
                                                <input type='hidden' name='recipe_id' value='{$row['recipe_id']}'>
                            
                                                <div class='cookcomcontent'>
                                                    <textarea name='comment' rows='5' placeholder='Write your comment...' required></textarea>
                                                </div>

                                                <div class='cookcomcontent'>";
                                                    if (isset($_COOKIE['user_id'])) { 
                                                        echo "<button type='submit' class='cookcombtn'>Submit</button>";
                                                    } else { 
                                                        echo "<button type='button' class='cookcombtn' onclick=\"openpopup('popup2')\">Submit</button>";
                                                    }

                                                echo"</div>

                                            </form>
                                           
                                            <div class='commentdisplay'>
                                                <h3>Comments:</h3>";
                                                $recipe_id = $row['recipe_id'];
                                                include 'displaycomment.php';
                                            echo "</div>

                                            </div>
                                        </div>";

                            echo "</div>";

                        $count++;

                            }
                        } else {
                            echo "<p>No recipes found.</p>";
                        }
                ?>
            </div>
        </div>
    </section>

    <div class="loadmore">
        <button id="loadMoreBtn" class='loadbtn'>Load More</button>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let loadMoreBtn = document.getElementById("loadMoreBtn");

            loadMoreBtn.addEventListener("click", function () {
                let hiddenCards = document.querySelectorAll(".cookbookrecipe.hidden");
                let cardsToShow = 2; 
                let count = 0;

                hiddenCards.forEach(card => {
                    if (count < cardsToShow) {
                        card.classList.remove("hidden");
                        count++;
                    }
                });

                
                if (document.querySelectorAll(".cookbookrecipe.hidden").length === 0) {
                    loadMoreBtn.style.display = "none";
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".starrating").forEach(starContainer => {
                let stars = starContainer.querySelectorAll(".stars i");
                let ratingInput = starContainer.querySelector(".selectedRating");

                stars.forEach((star, index1) => {
                    star.addEventListener("click", function () {
                        let recipeId = ratingInput.getAttribute("data-recipe-id");

                        if (star.classList.contains("active")) {
                            stars.forEach((s, i) => {
                                if (i >= index1) s.classList.remove("active");
                            });
                            ratingInput.value = index1;
                        } else {
                            stars.forEach((s, index2) => {
                                index2 <= index1 ? s.classList.add("active") : s.classList.remove("active");
                            });
                            ratingInput.value = index1 + 1;
                        }
                    });
                });
            });
        });

        function submitRating(event) {
            event.preventDefault();

            let form = event.target;
            let formData = new FormData(form);
            let stars = form.querySelectorAll(".stars i"); 
            let ratingInput = form.querySelector("input[name='rating']"); 

            stars.forEach(star => star.classList.remove("active"));

            fetch('ratingsubmit.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Rating submitted successfully!");
                   
                    document.querySelector('.avg-rating').innerText = data.average_rating;
                    updateStars(data.average_rating);
                    ratingInput.value = "";
                } else {
                    alert("Error submitting rating: " + data.error);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function updateStars(recipeId, avgRating) {
            let stars = document.querySelectorAll(`#recipe-${recipeId} .stars i`);

            stars.forEach((star, index) => {
                star.classList.remove('selected', 'half-selected');

                if (index < Math.floor(avgRating)) {
                    star.classList.add('selected'); // Full star
                } else if (index < avgRating) {
                    star.classList.add('half-selected'); // Half star
                }
            });
        }

    </script>    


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