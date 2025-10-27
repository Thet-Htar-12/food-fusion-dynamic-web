<?php
session_start();
include "connectdb.php";

if (isset($_GET['recipe_id'])) {
    $recipe_id = $_GET['recipe_id'];

    $sql = "DELETE FROM recipes WHERE recipe_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $recipe_id);
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Recipe deleted successfully!';
        } else {
            $_SESSION['error'] = 'Something went wrong while deleting the recipe.';
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = 'Failed to prepare the SQL statement.';
    }
} else {
    $_SESSION['error'] = 'No recipe ID provided for deletion.';
}

$conn->close();
header('Location: myrecipes.php');
exit();
?>