<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$conn = require_once 'connection.php';
$userid = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    try {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        // Check if email already exists for another user
        $check_email = "SELECT userid FROM users WHERE email = ? AND userid != ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("si", $email, $userid);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("This email is already registered to another account");
        }

        // Handle profile image upload if provided
        $image_sql = "";
        $new_file_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = $_FILES['image'];
            $imageFileType = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            
            // Validate file type
            $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
            if (!in_array($imageFileType, $allowedTypes)) {
                throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed");
            }

            // Generate unique filename
            $new_file_name = uniqid() . '.' . $imageFileType;
            $target_dir = "../uploads/users/";
            $target_file = $target_dir . $new_file_name;

            // Delete old profile image if exists
            $old_image_query = "SELECT profile_image FROM users WHERE userid = ?";
            $stmt = $conn->prepare($old_image_query);
            $stmt->bind_param("i", $userid);
            $stmt->execute();
            $old_image = $stmt->get_result()->fetch_assoc()['profile_image'];
            
            if ($old_image) {
                $old_image_path = "../uploads/users/" . $old_image;
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }

            // Upload new file
            if (!move_uploaded_file($image['tmp_name'], $target_file)) {
                throw new Exception("Failed to upload image. Please try again");
            }
            $image_sql = ", profile_image = ?";
        }

        // Update user information
        $sql = "UPDATE users SET firstname = ?, lastname = ?, email = ?, phone = ?" . $image_sql . 
               " WHERE userid = ?";
        $stmt = $conn->prepare($sql);
        
        if ($new_file_name) {
            $stmt->bind_param("sssssi", $firstname, $lastname, $email, $phone, $new_file_name, $userid);
        } else {
            $stmt->bind_param("ssssi", $firstname, $lastname, $email, $phone, $userid);
        }

        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['email'] = $email;
            
            header("Location: ../user/profile.php?success=Profile updated successfully!");
        } else {
            throw new Exception("Failed to update profile");
        }

    } catch (Exception $e) {
        header("Location: ../user/profile.php?error=" . urlencode($e->getMessage()));
    }
    exit();
}

$conn->close();
?>
