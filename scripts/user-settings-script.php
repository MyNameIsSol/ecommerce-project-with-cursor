<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$conn = require_once 'connection.php';
$userid = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    try {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Validate password length
        if (strlen($new_password) < 6) {
            throw new Exception("Password must be at least 6 characters long");
        }

        // Check if new passwords match
        if ($new_password !== $confirm_password) {
            throw new Exception("New passwords do not match");
        }

        // Verify old password
        $check_password = "SELECT password FROM users WHERE userid = ?";
        $stmt = $conn->prepare($check_password);
        $stmt->bind_param("i", $userid);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!password_verify($old_password, $user['password'])) {
            throw new Exception("Current password is incorrect");
        }

        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password
        $sql = "UPDATE users SET password = ? WHERE userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $hashed_password, $userid);

        if ($stmt->execute()) {
            header("Location: ../user/settings.php?success=Password updated successfully!");
        } else {
            throw new Exception("Failed to update password");
        }

    } catch (Exception $e) {
        header("Location: ../user/settings.php?error=" . urlencode($e->getMessage()));
    }
    exit();
}

$conn->close();
?>
