<?php
include "connectdb.php";

if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT recipe_image FROM recipes WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $stmt->bind_result($recipe_image);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM recipes WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipe_id);

    if ($stmt->execute()) {
        
        if (!empty($recipe_image) && file_exists($recipe_image)) {
            unlink($recipe_image);
        }
       echo "Recipe Removed!";
    } else {
        echo "Something went wrong while deleting the recipe.";
    }

    $stmt->close();
} else {
    echo "Select a recipe to delete first.";
}

$conn->close();
header('location: admindashboard.php');
exit();
?>
