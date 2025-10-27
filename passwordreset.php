<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    include 'connectdb.php';

    $email = $_POST['email'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    if (strlen($newpassword) < 3) {
        $_SESSION["reset-error"] = "Password must be at least 3 characters long.";
    } 
    elseif ($newpassword !== $confirmpassword) {
        $_SESSION["reset-error"] = "Passwords do not match.";
    } 
    else {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows() > 0) {
            $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_password, $email);
            $stmt->execute();
            $_SESSION["reset-success"] = "Your password has been reset successfully.";
        } else {
            $_SESSION["reset-error"] = "No account found with this email.";
        }

        $stmt->close();
    }

    $conn->close();

   
    header("Location: homepage.php");
    exit();
}
?>