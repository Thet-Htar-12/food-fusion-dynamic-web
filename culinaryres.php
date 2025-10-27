<?php
include "connectdb.php";
include "fetchuser.php";

$sql = "SELECT * FROM culinary_resources";
$result = $conn->query($sql);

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
            <a class="active" href="culinaryres.php">Culinary Resources</a>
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

    <section class="culinary">
        <h1>Culinary Resources</h1>
        <p>Enhance your cooking skills with our collection of resources! Explore downloadable recipe cards, step-by-step cooking tutorials, 
            and instructional videos covering essential techniques and kitchen hacks.</p>

        <div class="culres">
            <h3>Cooking Tutorials</h3>
            <div class="fileres">
            <?php
                $tutoQuery = "SELECT * FROM culinary_resources WHERE culinary_type = 'CookingTutorial'";
                $tutoResult = $conn->query($tutoQuery);

                if ($tutoResult->num_rows > 0) {
                    while ($row = $tutoResult->fetch_assoc()) {
                        $title = $row['culinary_title'];
                        $file = isset($row['culinary_file']) ? $row['culinary_file'] : '';

                        echo "<div class='culcard' data-type='file'>";
                            echo "<p>$title</p>";

                            if ($file) {
                                echo "<video controls>
                                        <source src='$file' type='video/mp4'>
                                        Your browser does not support the video tag.
                                    </video>";
                                echo "<a href='$file' download='$title.mp4' class='downloadlink'>Download Video</a>";
                                
                            }

                        echo "</div>";
                    }
                } else {
                    echo "<p>No resources found.</p>";
                }
            ?>
            </div>
        </div>

        <div class="culres">
            <h3>Instructional Videos</h3>
            <div class="videores">
                <?php
                    $videoQuery = "SELECT * FROM culinary_resources WHERE culinary_type = 'Instructional'";
                    $videoResult = $conn->query($videoQuery);

                    if ($videoResult->num_rows > 0) {
                        while ($row = $videoResult->fetch_assoc()) {
                            $title = $row['culinary_title'];
                            $video = isset($row['culinary_file']) ? $row['culinary_file'] : '';

                            echo "<div class='culcard' data-type='video'>";
                                echo "<p>$title</p>";

                                if ($video) {
                                    echo "<video controls>
                                            <source src='$video' type='video/mp4'>
                                            Your browser does not support the video tag.
                                        </video>";
                                    echo "<a href='$video' download='$title.mp4' class='downloadlink'>Download Video</a>";
                                    
                                }

                            echo "</div>";
                        }
                    } else {
                        echo "<p>No video resources found.</p>";
                    }
                ?>
            </div>
        </div>
        
        <div class="culres">
            <h3>Recipe Cards</h3>
            <div class="cardres">
            <?php
                $cardQuery = "SELECT * FROM culinary_resources WHERE culinary_type = 'RecipeCard'";
                $cardResult = $conn->query($cardQuery);

                    if ($cardResult->num_rows > 0) {
                        while ($row = $cardResult->fetch_assoc()) {
                            $title = $row['culinary_title'];
                            $card = isset($row['culinary_file']) ? $row['culinary_file'] : '';

                            echo "<div class='cardrecipe' data-type='video'>";
                                echo "<p>$title</p>";

                                if ($card) {
                                    echo "<img src='$card' alt='<?php echo $title ?>'<br>";
                                    echo "<a href='$card' download='" . basename($title) . "'>Download File</a>";
                                    echo "<a href='" . $row['culinary_file'] . "' target='_blank'>View File</a>";
                                }

                            echo "</div>";
                        }
                    } else {
                        echo "<p>No video resources found.</p>";
                    }
                ?>
            </div>
        </div>

        

    </section>

    <script>
        function filterContent() {
            const searchTerm = document.getElementById("culsearch").value.toLowerCase();
            const selectedFilter = document.getElementById("culfilter").value;
            const contentCards = document.querySelectorAll(".culcard");

        contentCards.forEach(card => {
            const cardText = card.textContent.toLowerCase();
            const cardType = card.getAttribute("data-type");

            const matchesSearch = cardText.includes(searchTerm);
            const matchesFilter = selectedFilter === "" || cardType === selectedFilter;

                if (matchesSearch && matchesFilter) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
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