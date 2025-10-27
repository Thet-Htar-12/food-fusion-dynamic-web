<?php
include "connectdb.php";
$message = "";

session_start();

$max_attempts = 3;
$lockout_time = 180;

$login_attempts = isset($_COOKIE['login_attempts']) ? (int)$_COOKIE['login_attempts'] : 0;
$last_attempt_time = isset($_COOKIE['last_attempt_time']) ? (int)$_COOKIE['last_attempt_time'] : 0;

if ($login_attempts >= $max_attempts) {
    $remaining_time = $lockout_time - (time() - $last_attempt_time);

    if($remaining_time > 0) {
        $_SESSION["error"] = "Too many failed attempts. Please try again after " . ceil($remaining_time / 60) . " minutes.";
        header("Location: homepage.php");
        exit();
    }
    else {
        setcookie('login_attempts', 0, time() + $lockout_time, "/");
        setcookie('last_attempt_time', 0, time() + $lockout_time, "/");
        $login_attempts = 0;
        $last_attempt_time = 0;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $login_attempts < $max_attempts) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT user_id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id_db, $name_db, $password_db, $role_db);
        $stmt->fetch();

        if (password_verify($password, $password_db)) {
            
            setcookie("email", $email, time() + (86400 * 30), "/");
            setcookie("name", $name_db, time() + (86400 * 30), "/");
            setcookie("user_id", $user_id_db, time() + (86400 * 30), "/");
            setcookie('login_attempts', 0, time() + $lockout_time, "/");
            setcookie('last_attempt_time', 0, time() + $lockout_time, "/");

            if ($role_db === 'admin') {
                header("Location: admindashboard.php");
            } else {
                header("Location: userdashboard.php");
            }
            exit();

        } 
        else {
            $login_attempts++;
            setcookie('login_attempts', $login_attempts, time() + $lockout_time, "/");
            setcookie('last_attempt_time', time(), time() + $lockout_time, "/");

            $remaining_attempts = $max_attempts - $login_attempts;
            $_SESSION["error"] = "Incorrect password. You have $remaining_attempts attempt left.";
        }
    } 
    else {
        $login_attempts++;
        setcookie('login_attempts', $login_attempts, time() + $lockout_time, "/");
        setcookie('last_attempt_time', time(), time() + $lockout_time, "/");

        $remaining_attempts = $max_attempts - $login_attempts;
        $_SESSION["error"] = "Email not found. You have $remaining_attempts attempt left.";
    }

    $stmt->close();
    $conn->close();

    header("Location: homepage.php");
    exit();
    
}

?>