<?php
include "connectdb.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(strip_tags(trim($_POST["fname"]))) . " " . htmlspecialchars(strip_tags(trim($_POST["lname"])));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(strip_tags(trim($_POST["phone"])));
    $message = htmlspecialchars(strip_tags(trim($_POST["message"])));

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    $stmt = $conn->prepare("INSERT INTO contact_us (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);
  
  
           if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: contactUs.php?status=success");
            exit();
        } else {
            $stmt->close();
            $conn->close();
            header("Location: contactUs.php?status=error&msg=Something went wrong. Please try again.");
            exit();
        }
    }
    ?>