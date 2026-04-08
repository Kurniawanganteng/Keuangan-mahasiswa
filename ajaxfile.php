<?php
include "init.php";

// Handle username availability check
if(isset($_POST['nama'])){
   $username = $_POST['username'];

   $result = $getFromU->checkUsername($username);
   $response = "Available.";
   
      if($result){
          $response = "Not Available.";
      }
   echo $response;
   die;
}

// Handle login
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Login attempt for: $email\n", FILE_APPEND);
    
    $result = $getFromU->login($email, $password);
    
    if($result === false){
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Login FAILED for: $email\n", FILE_APPEND);
        header("Location: " . BASE_URL . "index.php?error=1");
        exit();
    } else {
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Login SUCCESS for: $email\n", FILE_APPEND);
    }
}

// Handle signup
if(isset($_POST['signup'])){
    $first_name = $getFromU->checkInput($_POST['first_name']);
    $last_name = $getFromU->checkInput($_POST['last_name']);
    $email = $getFromU->checkInput($_POST['email']);
    $password = $getFromU->checkInput($_POST['password']);
    $confirm_password = $getFromU->checkInput($_POST['confirm_password']);

    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Signup attempt for: $email\n", FILE_APPEND);

    // Check if passwords match
    if($password !== $confirm_password){
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Signup FAILED: Password mismatch for $email\n", FILE_APPEND);
        header("Location: " . BASE_URL . "templates/2-sign-up.php?error=password_mismatch");
        exit();
    }

    // Check if email already exists
    if($getFromU->checkEmail($email)){
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Signup FAILED: Email exists for $email\n", FILE_APPEND);
        header("Location: " . BASE_URL . "templates/2-sign-up.php?error=email_exists");
        exit();
    }

    // Register user
    if($getFromU->register($first_name, $last_name, $email, $password)){
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Signup SUCCESS for: $email\n", FILE_APPEND);
        header("Location: " . BASE_URL . "templates/3-Dashboard.php");
        exit();
    } else {
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Signup FAILED: Registration error for $email\n", FILE_APPEND);
        header("Location: " . BASE_URL . "templates/2-sign-up.php?error=generic");
        exit();
    }
}

// Handle profile update
// Handle profile update
if(isset($_POST['update_profile'])){
    $userId = $_SESSION['UserId'];
    $fullname = $getFromU->checkInput($_POST['fullname']);
    $username = $getFromU->checkInput($_POST['username']);
    $email = $getFromU->checkInput($_POST['email']);
    $photo = null;

    $uploadOk = 1;
    $errorMsg = "";

    if(isset($_FILES['photo']) && $_FILES['photo']['name'] != '' && $_FILES['photo']['error'] === 0){
        $target_dir = "static/images/";
        // Ensure directory exists
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Generate unique filename
        $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $filename = uniqid('profile_', true) . '.' . $file_extension;
        $target_file = $target_dir . $filename;
        $imageFileType = $file_extension;
        
        // Allow certain file formats
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if(!in_array($imageFileType, $allowed)){
            $errorMsg = "Only JPG, JPEG, PNG, GIF, & WEBP files are allowed.";
            $uploadOk = 0;
        }

        // Check file size (limit to 5MB)
        if ($_FILES["photo"]["size"] > 5000000) {
            $errorMsg = "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Check if image file is a actual image or fake image
        if($uploadOk == 1) {
            $check = getimagesize($_FILES["photo"]["tmp_name"]);
            if($check === false) {
                $errorMsg = "File is not an image.";
                $uploadOk = 0;
            }
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                 // Store relative path without leading slash for BASE_URL compatibility
                 $photo = "static/images/" . $filename;
            } else {
                 $errorMsg = "Sorry, there was an error uploading your file.";
                 $uploadOk = 0;
            }
        }
    } else if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== 0 && $_FILES['photo']['error'] !== 4) {
        // Error 4 is "No file uploaded", which is fine (optional update)
        $errorMsg = "Upload error code: " . $_FILES['photo']['error'];
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if($getFromU->updateUserData($userId, $fullname, $username, $email, $photo)){
             header("Location: templates/10-Profile.php?msg=updated");
        } else {
             header("Location: templates/10-Profile.php?error=update_failed");
        }
    } else {
        header("Location: templates/10-Profile.php?error=" . urlencode($errorMsg));
    }
}
?>