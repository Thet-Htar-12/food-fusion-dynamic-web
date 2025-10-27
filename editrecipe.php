<?php
include "connectdb.php";
include "fetchuser.php";

$recipe = [
    'recipe_id' => '',
    'recipe_title' => '',
    'recipe_description' => '',
    'ingredients' => '',
    'instructions' => '',
    'cuisine_type' => '',
    'dietary_preference' => '',
    'difficulty' => '',
    'recipe_video' => '',
    'recipe_image' => ''
];

$error_message = '';
$success_message = '';

if (isset($_GET['recipe_id'])) {
    $recipe_id = intval($_GET['recipe_id']); 

    $sql = "SELECT * FROM recipes WHERE recipe_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $recipe = $result->fetch_assoc();
    } else {
        $error_message = "Recipe not found!";
        header("Location: myrecipes.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipe_id = intval($_POST['recipe_id']);
    $title = trim($_POST['recipe_title']);
    $description = trim($_POST['recipe_description']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $cuisine_type = trim($_POST['cuisine_type']);
    $dietary_preference = trim($_POST['dietary_preference']);
    $difficulty = trim($_POST['difficulty']);
    $video_url = trim($_POST['recipe_video']);


    if (!empty($video_url) && !preg_match('/^https:\/\/www\.youtube\.com\/embed\/.+$/', $video_url)) {
        $error_message = "Error: YouTube URL must be in https://www.youtube.com/embed/ format";
    } else {
        if (!empty($_FILES["recipe_image"]["name"])) {
            $upload_dir = 'images/';
            $file_tmp = $_FILES["recipe_image"]["tmp_name"];
            $file_name = basename($_FILES["recipe_image"]["name"]);
            $file_size = $_FILES["recipe_image"]["size"];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
            $max_file_size = 2 * 1024 * 1024; 

            $check = getimagesize($file_tmp);
            if ($check === false) {
                $error_message = "Error: Uploaded file is not a valid image.";
            }
            elseif (!in_array($file_ext, $allowed_extensions)) {
                $error_message = "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
            }
            elseif ($file_size > $max_file_size) {
                $error_message = "Error: Image size must not exceed 2MB.";
            }
            else {
                $new_file_name = uniqid("recipe_", true) . "." . $file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_file)) {
                    $recipe_image = $target_file; 
                } else {
                    $error_message = "Error: Could not upload image.";
                }
            }
        } else {
            $recipe_image = $recipe['recipe_image'];
        }
        
        if (empty($error_message)) {
            $sql = "UPDATE recipes 
                    SET recipe_title = ?, recipe_description = ?, ingredients = ?, instructions = ?, 
                        cuisine_type = ?, dietary_preference = ?, difficulty = ?, 
                        recipe_image = ?, recipe_video = ?
                    WHERE recipe_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssssi", $title, $description, $ingredients, $instructions, 
                                          $cuisine_type, $dietary_preference, $difficulty, 
                                          $recipe_image, $video_url, $recipe_id);

            if ($stmt->execute()) {
                $success_message = "Recipe has been updated successfully!";
                
                $recipe = [
                    'recipe_id' => $recipe_id,
                    'recipe_title' => $title,
                    'recipe_description' => $description,
                    'ingredients' => $ingredients,
                    'instructions' => $instructions,
                    'cuisine_type' => $cuisine_type,
                    'dietary_preference' => $dietary_preference,
                    'difficulty' => $difficulty,
                    'recipe_video' => $video_url,
                    'recipe_image' => $recipe_image
                ];
            } else {
                $error_message = "Error: Could not update your recipe.";
            }
        }
    }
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
    
    <section class="recipesubmitform">
        <div class="recipesubmission">

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <h3>Update Your Recipe Here</h3>
            <form action="editrecipe.php?recipe_id=<?php echo isset($recipe['recipe_id']) ? htmlspecialchars($recipe['recipe_id']) : ''; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="recipe_id" value="<?php echo htmlspecialchars($recipe['recipe_id']); ?>" >

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Recipe Title</label>
                        <input type="text" name="recipe_title" value="<?php echo htmlspecialchars($recipe['recipe_title']); ?>">
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Recipe Description</label>
                        <input type="text" name="recipe_description" value="<?php echo htmlspecialchars($recipe['recipe_description']); ?>">
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Cuisine Type</label>
                        <input type="text" name="cuisine_type" value="<?php echo htmlspecialchars($recipe['cuisine_type']); ?>">
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Ingredients</label>
                        <textarea name="ingredients" ><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Instructions and Cooking Tips (Cooking Tips are Optional)</label>
                        <textarea name="instructions" ><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label>Video Link:</label>
                        <input type="url" name="recipe_video" value="<?php echo htmlspecialchars($recipe['recipe_video']); ?>">
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <select name="dietary_preference" id="dietary">
                            <option value="Non-Vegetarian" <?php if ($recipe['dietary_preference'] == 'Non-Vegetarian') echo 'selected'; ?>>Non-Vegetarian</option>
                            <option value="Vegetarian" <?php if ($recipe['dietary_preference'] == 'Vegetarian') echo 'selected'; ?>>Vegetarian</option>
                            <option value="Vegan" <?php if ($recipe['dietary_preference'] == 'Vegan') echo 'selected'; ?>>Vegan</option>
                            <option value="Gluten-Free" <?php if ($recipe['dietary_preference'] == 'Gluten-Free') echo 'selected'; ?>>Gluten-Free</option>
                            <option value="Dairy-Free" <?php if ($recipe['dietary_preference'] == 'Dairy-Free') echo 'selected'; ?>>Dairy-Free</option>
                            <option value="Keto" <?php if ($recipe['dietary_preference'] == 'Keto') echo 'selected'; ?>>Keto</option>
                            <option value="Halal" <?php if ($recipe['dietary_preference'] == 'Halal') echo 'selected'; ?>>Halal</option>
                        </select>
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <select name="difficulty" id="rdifficulty">
                            <option value="Easy" <?php if ($recipe['difficulty'] == 'Easy') echo 'selected'; ?>>Easy</option>
                            <option value="Medium" <?php if ($recipe['difficulty'] == 'Medium') echo 'selected'; ?>>Medium</option>
                            <option value="Hard" <?php if ($recipe['difficulty'] == 'Hard') echo 'selected'; ?>>Hard</option>
                        </select>
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <label for="recipeimage">Update Recipe Image: <br> (Leave the field blank, if you don't want to update the image.)</label>
                        <input type="file" name="recipe_image">
                        <?php if (!empty($recipe['recipe_image'])): ?>
                            <p>Current image: <?php echo basename($recipe['recipe_image']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="rsformcontent">
                    <div class="rsformcol">
                        <button type="submit">Update Recipe</button>
                    </div>
                </div>
                
            </form>

        </div>

        <div class="btnback">
            <a href="myrecipes.php"><i class="fa-solid fa-chevron-left"></i> Back to My Recipes</a>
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
