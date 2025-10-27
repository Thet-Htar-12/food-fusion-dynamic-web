<?php
  $commentsQuery = "SELECT comments.comment_text, users.name, comments.created_at 
  FROM comments 
  JOIN users  ON comments.user_id = users.user_id
  WHERE comments.recipe_id = ?
  ORDER BY comments.created_at DESC";

$stmt = $conn->prepare($commentsQuery);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$commentsResult = $stmt->get_result();

if ($commentsResult->num_rows > 0) {
while ($comment = $commentsResult->fetch_assoc()) {
echo "<p><b>{$comment['name']}:</b> {$comment['comment_text']}</p>";
}
} 
else {
echo "<p>No comments yet. Be the first to comment!</p>";
}     
?>  