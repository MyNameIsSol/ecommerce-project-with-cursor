<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

$conn = require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $userid = (int)$_GET['id'];

    // Check if user exists
    $check_user = "SELECT userid, profile_image FROM users WHERE userid = ?";
    $stmt = $conn->prepare($check_user);
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header("Location: ../admin/users.php?error=invalid_user");
        exit();
    }

    // Get user's profile image before deletion
    $user = $result->fetch_assoc();
    $profile_image = $user['profile_image'];

    // Delete the user
    $sql = "DELETE FROM users WHERE userid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userid);

    if ($stmt->execute()) {
        // Delete profile image if exists
        if ($profile_image) {
            $image_path = "../uploads/users/" . $profile_image;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        header("Location: ../admin/users.php?success=user_deleted");
    } else {
        header("Location: ../admin/users.php?error=delete_failed");
    }

    $stmt->close();
} else {
    header("Location: ../admin/users.php");
}

$conn->close();
?>
