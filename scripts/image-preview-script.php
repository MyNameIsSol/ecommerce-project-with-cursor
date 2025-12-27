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
        $product_id = $conn->real_escape_string($_POST['product_id']);
        
        // Validate product exists
        $check_product = "SELECT product_id FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($check_product);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception("Invalid product selected");
        }

        // Handle image upload
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
            throw new Exception("Please select an image to upload");
        }

        $image = $_FILES['image'];
        $imageFileType = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        
        // Validate file type
        $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if (!in_array($imageFileType, $allowedTypes)) {
            throw new Exception("Invalid file type. Please upload JPG, PNG, GIF, or WEBP files only");
        }

        // Validate file size (5MB max)
        $maxFileSize = 5 * 1024 * 1024;
        if ($image['size'] > $maxFileSize) {
            throw new Exception("File is too large. Maximum size is 5MB");
        }

        // Generate unique filename
        $new_file_name = uniqid() . '.' . $imageFileType;
        $target_dir = "../uploads/products/";
        $target_file = $target_dir . $new_file_name;

        // Upload file
        if (!move_uploaded_file($image['tmp_name'], $target_file)) {
            throw new Exception("Failed to upload image. Please try again");
        }

        // Insert into database
        $sql = "INSERT INTO product_images (product_id, image) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $product_id, $new_file_name);

        if ($stmt->execute()) {
            header("Location: ../admin/add-image-preview.php?success=Image uploaded successfully!");
        } else {
            unlink($target_file); // Delete uploaded file if database insert fails
            throw new Exception("Failed to save image information. Please try again");
        }

    } catch (Exception $e) {
        header("Location: ../admin/add-image-preview.php?error=" . urlencode($e->getMessage()));
    }
    exit();
}

$conn->close();
?>
