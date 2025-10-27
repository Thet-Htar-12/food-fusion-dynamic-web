<?php
include('connectdb.php');
include "fetchuser.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Recipe not found.";
    exit;
}

$recipe_id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT recipes.*, users.name,
            (SELECT COALESCE(SUM(rating_value) / COUNT(DISTINCT user_id), 0) 
             FROM ratings WHERE ratings.recipe_id = '$recipe_id') AS average_rating
            FROM recipes INNER JOIN users ON recipes.user_id = users.user_id 
            WHERE recipes.recipe_id = '$recipe_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $dish = mysqli_fetch_array($result);
} else {
    echo "Recipe not found.";
    exit;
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

    
    <section class="detailedrecipe">

        <div class="recipedetails">
            <h2><?php echo $dish['recipe_title']; ?></h2>
            <h4>By: <?php echo $dish['name']; ?></h4>

            <div class="avgstars">
                <?php
                    $avgRating = isset($dish['average_rating']) ? round($dish['average_rating'], 1) : 0;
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
                ?>
                <p><span class='avg-rating'><?php echo number_format($avgRating, 1); ?></span> average rating</p>
            </div>

            <div class="recipecontent">
                <div class="recipeinfo">
                    <img src="<?php echo $dish['recipe_image']; ?>" alt="<?php echo $dish['recipe_title']; ?>">
                </div>

                <div class="recipeinfo">
                    <h3>Description:</h3>
                    <p><?php echo $dish['recipe_description']; ?></p>
                
                    <h3>Difficulty Level:</h3>
                    <p><?php echo $dish['difficulty']; ?></p>
            
                    <h3>Dietary Preference:</h3>
                    <p><?php echo $dish['dietary_preference']; ?></p>
                
                    <h3>Ingredients:</h3>
                    <p><?php echo nl2br($dish['ingredients']); ?></p>
            
                    <h3>Instruction:</h3>
                    <p><?php echo nl2br($dish['instructions']); ?></p>
                
                </div>


                <div class="recipeinfo">
                    <?php
                        if (!empty($dish['recipe_video'])) {
                            $url = $dish['recipe_video'];
                            
                            
                            if (strpos($url, 'https://www.youtube.com/embed/') === 0) {
                                
                                $parts = explode('/embed/', $url);
                                if (count($parts) > 1) {
                                    $videoId = $parts[1];
                                   
                                    $videoId = strtok($videoId, '?');
                                    
                                    if (preg_match('/^[a-zA-Z0-9_-]+$/', $videoId)) {
                                        $embedUrl = "https://www.youtube.com/embed/$videoId";
                                        echo "<p class='hiddenVideoLink'>Watch Recipe Video: <br>$embedUrl</p>";
                                        echo "<iframe class='videoiframe' src='$embedUrl' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen></iframe>";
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
                    ?>
                </div>

            </div>
        </div>

        <div class="recipebtns">
            <button onclick="window.print()" class="pdfbtn"><i class="fa-solid fa-print"></i> Print</button>
        </div>

        <div class="recipecomment">

            <div class="starrating">

                <form method="POST" action="ratingsubmit.php" onsubmit="submitRating(event);">

                    <input type="hidden" name="recipe_id" value="<?php echo $dish['recipe_id']; ?>">
                    <input type="hidden" name="rating" id="selectedRating" value="">

                    <p>Rate this Recipe</p>
                    <div class="stars">
                        <i class="fa-solid fa-star" data-value="1"></i>
                        <i class="fa-solid fa-star" data-value="2"></i>
                        <i class="fa-solid fa-star" data-value="3"></i>
                        <i class="fa-solid fa-star" data-value="4"></i>
                        <i class="fa-solid fa-star" data-value="5"></i>
                    </div>

                    <?php if (isset($_COOKIE['email'])) { ?>
                        <button class="ratingbtn" type="submit">Submit</button>
                    <?php } else { ?>
                        <button type="button" class="ratingbtn" onclick="openpopup('popup2')">Submit</button>
                    <?php } ?>

                </form>
            </div>

            <div class="comment" id='comment-form'> 

                <h3>Leave your comment here</h3>

                <form class="commentform" action="commentsubmit.php" method="POST">

                    <input type="hidden" name="recipe_id" value="<?php echo $dish['recipe_id']; ?>">

                    <div class="comformcontent">
                        <textarea name="comment" rows="5" placeholder="Write your comment..." required></textarea>
                    </div>

                    <div class="comformcontent">
                        <?php if(isset($_COOKIE['email'])) { ?>
                            <button type="submit" class="comformbtn" >Submit</button>
                        <?php } else { ?>
                            <button type="button" class="comformbtn" onclick="openpopup('popup2')">Submit</button>
                        <?php } ?>
                    </div>

                </form>

                <div class="commentdisplay">
                    <h3>Comments:</h3>
                    <?php 
                        $recipe_id = $dish['recipe_id']; 
                        include "displaycomment.php";
                    ?>
                </div> 

            </div>
        </div>

        <div class="backbtn">
            <a href="recipecollection.php"><i class="fa-solid fa-chevron-left"></i> Back to Recipe Collection</a>
        </div>

    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const stars = document.querySelectorAll(".stars i");
            const ratingInput = document.getElementById("selectedRating");

            stars.forEach((star, index1) => {
                star.addEventListener("click", function () {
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