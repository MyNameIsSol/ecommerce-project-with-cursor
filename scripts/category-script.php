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
        // Get form data
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $admin_id = $_SESSION['admin_id'];

        // Handle file upload if exists
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/categories/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image = $_FILES['image'];
            $imageFileType = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            $newFileName = uniqid() . '.' . $imageFileType;
            $target_file = $target_dir . $newFileName;

            // Validate file
            $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
            $maxFileSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($imageFileType, $allowedTypes)) {
                throw new Exception("Invalid file type. Please upload JPG, PNG or GIF files only.");
            }

            if ($image['size'] > $maxFileSize) {
                throw new Exception("File is too large. Maximum size is 5MB.");
            }

            // Upload file
            if (!move_uploaded_file($image['tmp_name'], $target_file)) {
                throw new Exception("Failed to upload image. Please try again.");
            }
            $image_path = $newFileName;
        }

        // Check if category name already exists
        $check_sql = "SELECT category_id FROM categories WHERE name = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            if ($image_path) {
                unlink("../uploads/categories/" . $image_path);
            }
            throw new Exception("Category name already exists!");
        }

        // Prepare and execute SQL query
        $sql = "INSERT INTO categories (name, description, image, created_by) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $name, $description, $image_path, $admin_id);

        if ($stmt->execute()) {
            header("Location: ../admin/add-category.php?success=Category added successfully!");
        } else {
            // Delete uploaded file if database insert fails
            if ($image_path) {
                unlink("../uploads/categories/" . $image_path);
            }
            throw new Exception("Failed to add category. Please try again.");
        }

    } catch (Exception $e) {
        header("Location: ../admin/add-category.php?error=" . urlencode($e->getMessage()));
    }
    exit();
}

$conn->close();
?>
