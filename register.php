<?php
session_start();
include "connectdb.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $name = $firstname . " " . $lastname;
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = 'user';

    
    if (!preg_match("/^[a-zA-Z]+$/", $firstname) || !preg_match("/^[a-zA-Z]+$/", $lastname)) {
        $_SESSION["errors"] = "Name must contain only letters.";
        header("Location: homepage.php"); 
        exit();
    }

    
    if (strlen($password) < 3) {
        $_SESSION["errors"] = "Password must be at least 3 characters long.";
        header("Location: homepage.php");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $profile_picture = NULL;
    
    if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == UPLOAD_ERR_OK) {
        $upload_dir = "images/";
        
        if (!file_exists($upload_dir)) {
            if (!mkdir($upload_dir, 0755, true)) {
                $_SESSION["errors"] = "Failed to create upload directory.";
                header("Location: homepage.php");
                exit();
            }
        }

        $file_tmp = $_FILES["profile_picture"]["tmp_name"];
        $file_name = basename($_FILES["profile_picture"]["name"]);
        $file_size = $_FILES["profile_picture"]["size"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
        $max_file_size = 2 * 1024 * 1024; 

        $check = getimagesize($file_tmp);
        if ($check === false) {
            $_SESSION["errors"] = "Uploaded file is not a valid image.";
            header("Location: homepage.php");
            exit();
        }

        if (!in_array($file_ext, $allowed_extensions)) {
            $_SESSION["errors"] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
            header("Location: homepage.php");
            exit();
        }

        if ($file_size > $max_file_size) {
            $_SESSION["errors"] = "Image size must not exceed 2MB.";
            header("Location: homepage.php");
            exit();
        }

        $new_file_name = uniqid("profile_", true) . "." . $file_ext;
        $target_file = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $target_file)) {
            $profile_picture = $target_file;
        } else {
            $_SESSION["errors"] = "Error uploading profile picture. Please try again.";
            header("Location: homepage.php");
            exit();
        }
    } else {
        
        if ($_FILES["profile_picture"]["error"] != UPLOAD_ERR_NO_FILE) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE => 'File is too large (server limit)',
                UPLOAD_ERR_FORM_SIZE => 'File is too large (form limit)',
                UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
            ];
            $_SESSION["errors"] = $upload_errors[$_FILES["profile_picture"]["error"]] ?? 'Unknown upload error';
            header("Location: homepage.php");
            exit();
        }
    }

    $checkemail = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $checkemail->bind_param("s", $email);
    $checkemail->execute();
    $checkemail->store_result();

    if ($checkemail->num_rows > 0) {
        $_SESSION["errors"] = "This email already has an account.";
        header("Location: homepage.php");
        exit();
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, profile_picture, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $hashed_password, $profile_picture, $role);

        if ($stmt->execute()) {
            $_SESSION["successful"] = "Account created successfully!";
            header("Location: homepage.php");
            exit();
        } else {
            $_SESSION["errors"] = "Error creating account!";
            header("Location: homepage.php");
            exit();
        }

        $stmt->close();
    }

    $checkemail->close();
    $conn->close();
}
?>
