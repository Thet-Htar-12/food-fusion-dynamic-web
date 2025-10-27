<?php
session_start();
include 'connectdb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_COOKIE['user_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

   
    if (strlen($new_password) < 3) {
        $_SESSION['change-password-error'] = "Password must be at least 3 characters long.";
        header("Location: changepassword.php");
        exit();
    }

    if ($new_password !== $confirm_password) {
        $_SESSION['change-password-error'] = "New passwords do not match.";
        header("Location: changepassword.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($db_password);
    $stmt->fetch();

    if (!password_verify($current_password, $db_password)) {
        $_SESSION['change-password-error'] = "Current password is incorrect.";
        header("Location: changepassword.php");
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $hashed_password, $user_id);
    if ($stmt->execute()) {
        $_SESSION['change-password-success'] = "Password changed successfully.";
    } else {
        $_SESSION['change-password-error'] = "Error updating password.";
    }

    $stmt->close();
    $conn->close();

    header("Location: changepassword.php");
    exit();
}
?>
