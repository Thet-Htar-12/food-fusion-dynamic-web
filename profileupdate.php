<?php
session_start();
include "connectdb.php";

$user_email = $_COOKIE['email'];
$message = '';

if (!empty($_FILES['profile_picture']['name'])) {
    $target_dir = "images/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
    $new_filename = "user_" . md5($user_email) . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    $check = getimagesize($_FILES['profile_picture']['tmp_name']);
    if ($check !== false) {
        
        if ($_FILES['profile_picture']['size'] > 2000000) {
            $message = "Sorry, your file is too large (max 2MB).";
        } else {
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                    
                    $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE email = ?");
                    $stmt->bind_param("ss", $target_file, $user_email);
                    
                    if ($stmt->execute()) {
                        $message = "Profile picture updated successfully!";
                    } else {
                        $message = "Error updating database: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $message = "Sorry, there was an error uploading your file.";
                }
            } else {
                $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            }
        }
    } else {
        $message = "File is not an image.";
    }
}

if (!empty($_POST['fullname'])) {
    $new_name = trim($_POST['fullname']);
    
    if (strlen($new_name) > 2 && strlen($new_name) < 100) {
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE email = ?");
        $stmt->bind_param("ss", $new_name, $user_email);
        
        if ($stmt->execute()) {
            
            setcookie('name', $new_name, time() + (86400 * 30), "/"); 
            $message .= $message ? "<br>Name also updated!" : "Name updated successfully!";
        } else {
            $message .= $message ? "<br>Error updating name." : "Error updating name.";
        }
        $stmt->close();
    } else {
        $message .= $message ? "<br>Invalid name format." : "Invalid name format.";
    }
}

$conn->close();

$_SESSION['profile_update_message'] = $message;
header("Location: userdashboard.php");
exit();
?>