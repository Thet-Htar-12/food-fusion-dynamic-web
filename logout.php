<?php
setcookie("email", "", time() - 3600, "/");
setcookie("name", "", time() - 3600, "/");
setcookie("user_id", "", time() - 3600, "/");
setcookie("login_attempts", "", time() - 3600, "/");
setcookie("last_attempt_time", "", time() - 3600, "/");

header("Location: homepage.php");
exit();
?>