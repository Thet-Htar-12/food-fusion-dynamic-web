<?php
include "connectdb.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_recipe'])) {
    
    $recipe_id = $_POST['recipe_id'];
    $recipe_name = $_POST['recipe_title'];
    $recipe_description = $_POST['recipe_description'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];
    $cuisine_type = $_POST['cuisine_type'];
    $dietary_preference = $_POST['dietary_preference'];
    $difficulty = $_POST['difficulty'];
    $recipe_video = $_POST['recipe_video'];
    $current_image = $_POST['current_image'];

    $recipe_image = $current_image;
    $image_uploaded = false;
    
    if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "images/";
        $imageFileType = strtolower(pathinfo($_FILES["recipe_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;

        $check = getimagesize($_FILES["recipe_image"]["tmp_name"]);
        if ($check === false) {
            $_SESSION['error_admin'] = "File is not an image.";
            header("Location: admindashboard.php");
            exit();
        }

        if ($_FILES["recipe_image"]["size"] > 2000000) {
            $_SESSION['error_admin'] = "Image must be less than 2MB";
            header("Location: admindashboard.php");
            exit();
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed)) {
            $_SESSION['error_admin'] = "Only JPG, JPEG, PNG & GIF files are allowed";
            header("Location: admindashboard.php");
            exit();
        }

        if (move_uploaded_file($_FILES["recipe_image"]["tmp_name"], $target_file)) {
            $image_uploaded = true;
            $recipe_image = $target_file;

            if (!empty($current_image) && file_exists($current_image)) {
                unlink($current_image);
            }
        } else {
            $_SESSION['error_admin'] = "Error uploading image";
            header("Location: admindashboard.php");
            exit();
        }
    }

    $query = "UPDATE recipes SET 
              recipe_title = ?, 
              recipe_description = ?, 
              ingredients = ?, 
              instructions = ?, 
              cuisine_type = ?, 
              dietary_preference = ?, 
              difficulty = ?, 
              recipe_video = ?";

    if ($image_uploaded) {
        $query .= ", recipe_image = ?";
    }
    $query .= " WHERE recipe_id = ?";

    $stmt = $conn->prepare($query);

    if ($image_uploaded) {
        $stmt->bind_param("sssssssssi", 
            $recipe_name,
            $recipe_description,
            $ingredients,
            $instructions,
            $cuisine_type,
            $dietary_preference,
            $difficulty,
            $recipe_video,
            $recipe_image,
            $recipe_id
        );
    } else {
        $stmt->bind_param("ssssssssi", 
            $recipe_name,
            $recipe_description,
            $ingredients,
            $instructions,
            $cuisine_type,
            $dietary_preference,
            $difficulty,
            $recipe_video,
            $recipe_id
        );
    }

    if ($stmt->execute()) {
        echo "Recipe updated successfully!";
    } else {
        echo "Error updating recipe: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
    
    header("Location: admindashboard.php");
    exit();
}

header("Location: admindashboard.php");
exit();
?>
