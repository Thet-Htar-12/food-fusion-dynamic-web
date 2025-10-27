<?php
session_start();
include 'connectdb.php';

$recipe_id = $_POST['recipe_id'] ?? null;
$user_id = htmlspecialchars($_COOKIE['user_id']); 
$comment = $_POST['comment'] ?? '';

$redirect_url = $_SERVER['HTTP_REFERER'] ?? 'homepage.php';

if (!$recipe_id || empty($comment)) {
    $_SESSION['comment_error'] = "Comment cannot be empty!";
    header("Location: $redirect_url");
    exit;
}

$sql = "INSERT INTO comments (user_id, recipe_id, comment_text, created_at) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $user_id, $recipe_id, $comment);
$stmt->execute();

if (strpos($redirect_url, 'communitycookbook.php') !== false) {
    
    $redirect_url .= "#recipe-" . $recipe_id;
} else {
    
    $redirect_url .= "#comment-form";
}

$_SESSION['comment_success'] = "Comment submitted successfully!";
header("Location: $redirect_url");
exit;
?>