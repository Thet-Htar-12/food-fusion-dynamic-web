<?php
include 'connectdb.php';

$recipe_id = $_POST['recipe_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$user_id = htmlspecialchars($_COOKIE['user_id']);

if (!$recipe_id || !$rating) {
    echo json_encode(["success" => false, "error" => "Stars haven't selected yet."]);
    exit;
}

$check_sql = "SELECT * FROM ratings WHERE user_id = ? AND recipe_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ii", $user_id, $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
   
    $update_sql = "UPDATE ratings SET rating_value = ? WHERE user_id = ? AND recipe_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("iii", $rating, $user_id, $recipe_id);
} else {
    
    $insert_sql = "INSERT INTO ratings (user_id, recipe_id, rating_value) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("iii", $user_id, $recipe_id, $rating);
}

$stmt->execute();

$sql = "SELECT COALESCE(AVG(rating_value), 0) AS average_rating FROM ratings WHERE recipe_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode(["success" => true, "average_rating" => round($result['average_rating'], 1)]);
?>