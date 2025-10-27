<?php
include "connectdb.php";
include "fetchuser.php";

$sql = "SELECT * FROM educational_resources";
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
            <a href="culinaryres.php">Culinary Resources</a>
            <a class="active" href="educationalres.php">Educational Resources</a>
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

    <section class="educational">
        <h1>Educational Resources</h1>
        <p>Expand your knowledge with our carefully curated educational resources. Discover insightful articles, expert guides, 
            and in-depth lessons on renewable energy topics.</p>

        <div class="edures">
            <h3>Resources</h3>
            <div class="edufile">
                <?php
                    $resources = "SELECT * FROM educational_resources WHERE education_type = 'Resource'";
                    $eduResource = $conn->query($resources);

                    if ($eduResource->num_rows > 0) {
                        while ($row = $eduResource->fetch_assoc()) {
                            $title = $row['education_title'];
                            $resourceFile = isset($row['education_file']) ? $row['education_file'] : '';

                            echo "<div class='educard'>";
                                echo "<p>$title</p>";

                                if ($resourceFile) {
                                    if (!empty($resourceFile)) {
                                        echo "<div class='pdfpreview'>";
                                        echo "<a href='$resourceFile' download='" . basename($resourceFile) . "'>Download PDF</a><br>";
                                        echo "<a href='viewpdf.php?file=" . urlencode(basename($resourceFile)) . "' target='_blank'>View File</a>";
                                        echo "</div>";
                                    }
                                    }

                            echo "</div>";
                            }
                    } else {
                        echo "<p>No resources found.</p>";
                    }
                ?>
            </div>
        </div>

        <div class="edures">
            <h3>Infographics</h3>
            <div class="edufile">
                <?php
                    $resources = "SELECT * FROM educational_resources WHERE education_type = 'Infographic'";
                    $eduResource = $conn->query($resources);

                    if ($eduResource->num_rows > 0) {
                        while ($row = $eduResource->fetch_assoc()) {
                            $title = $row['education_title'];
                            $resourceFile = isset($row['education_file']) ? $row['education_file'] : '';

                            echo "<div class='eduinfo'>";
                                echo "<p>$title</p>";

                                if ($resourceFile) {
                                    if (!empty($resourceFile)) {
                                        echo "<div class='infopreview'>";
                                        echo "<img src='$resourceFile' alt='Infographic' class'eduinfo'>";
                                            echo "<div class= 'infobtn'>";
                                                echo "<br><a href='$resourceFile' download='" . basename($resourceFile) . "'>Download PNG</a>";
                                                echo "<br><a href='" . $row['education_file'] . "' target='_blank'>View Infographic</a>";
                                            echo "</div>";
                                        echo "</div>";
                                    }
                                    }

                            echo "</div>";
                            }
                    } else {
                        echo "<p>No resources found.</p>";
                    }
                ?>
            </div>
        </div>

        <div class="edures">
            <h3>Videos</h3>
            <div class="edufile">
                <?php
                    
                    $resources = "SELECT * FROM educational_resources WHERE education_type = 'Video'";
                    $eduResource = $conn->query($resources);

                    if ($eduResource->num_rows > 0) {
                        while ($row = $eduResource->fetch_assoc()) {
                            $title = $row['education_title'];
                            $resourceFile = isset($row['education_file']) ? $row['education_file'] : '';

                                
                                echo "<div class='eduvideo'>";
                                    echo "<p>$title</p>";

                                
                                    if ($resourceFile) {
                                        echo "<video controls>
                                                <source src='$resourceFile' type='video/mp4'>
                                                Your browser does not support the video tag.
                                            </video>";
                                        echo "<a href='$resourceFile' download='$title.mp4' class='downloadlink'>Download Video</a>";
                                        
                                    }

                                echo "</div>";
                                }
                    } else {
                        echo "<p>No resources found.</p>";
                    }
                ?>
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