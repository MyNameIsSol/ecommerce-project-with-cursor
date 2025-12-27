<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

$conn = require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $userid = isset($_POST['userid']) ? (int)$_POST['userid'] : 0;

        // Check if user exists
        $check_user = "SELECT userid FROM users WHERE userid = ?";
        $stmt = $conn->prepare($check_user);
        $stmt->bind_param("i", $userid);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception("Invalid user ID");
        }

        // Handle user info update
        if (isset($_POST['update_info'])) {
            $firstname = $conn->real_escape_string($_POST['firstname']);
            $lastname = $conn->real_escape_string($_POST['lastname']);
            $email = $conn->real_escape_string($_POST['email']);
            $phone = $conn->real_escape_string($_POST['phone']);
            $status = $conn->real_escape_string($_POST['status']);

            // Check if email already exists for another user
            $check_email = "SELECT userid FROM users WHERE email = ? AND userid != ?";
            $stmt = $conn->prepare($check_email);
            $stmt->bind_param("si", $email, $userid);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("Email already exists for another user");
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
                    throw new Exception("Invalid file type. Please upload a JPG, JPEG, PNG, or GIF file");
                }

                // Generate unique filename
                $new_file_name = uniqid() . '.' . $imageFileType;
                $target_dir = "../uploads/users/";
                $target_file = $target_dir . $new_file_name;

                // Upload file
                if (!move_uploaded_file($image['tmp_name'], $target_file)) {
                    throw new Exception("Failed to upload image. Please try again");
                }
                $image_sql = ", profile_image = ?";
            }

            // Update user information
            $sql = "UPDATE users SET firstname = ?, lastname = ?, email = ?, phone = ?, status = ?" . $image_sql . 
                   " WHERE userid = ?";
            $stmt = $conn->prepare($sql);
            
            if ($new_file_name) {
                $stmt->bind_param("ssssssi", $firstname, $lastname, $email, $phone, $status, $new_file_name, $userid);
            } else {
                $stmt->bind_param("sssssi", $firstname, $lastname, $email, $phone, $status, $userid);
            }

            if (!$stmt->execute()) {
                throw new Exception("Failed to update user information");
            }

            header("Location: ../admin/update-user.php?id=" . $userid . "&success=User information updated successfully!");
            exit();
        }

        // Handle password change
        if (isset($_POST['change_password'])) {
            $new_password = $_POST['new_password'];

            // Validate password length
            if (strlen($new_password) < 6) {
                throw new Exception("Password must be at least 6 characters long");
            }

            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password
            $sql = "UPDATE users SET password = ? WHERE userid = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $hashed_password, $userid);

            if (!$stmt->execute()) {
                throw new Exception("Failed to update password");
            }

            header("Location: ../admin/update-user.php?id=" . $userid . "&success=Password updated successfully!");
            exit();
        }

    } catch (Exception $e) {
        error_log("Error in update-user-script.php: " . $e->getMessage());
        header("Location: ../admin/update-user.php?id=" . $userid . "&error=" . urlencode($e->getMessage()));
        exit();
    }

    if (isset($stmt)) {
        $stmt->close();
    }
}

$conn->close();
?>
