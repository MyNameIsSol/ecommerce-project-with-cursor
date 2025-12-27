<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Check if category ID is provided
if (!isset($_GET['id'])) {
    header("Location: ../admin/add-category.php?error=no_id");
    exit();
}

$conn = require_once 'connection.php';
$category_id = $conn->real_escape_string($_GET['id']);

// Get category image name first (if exists)
$sql = "SELECT image FROM categories WHERE category_id = '$category_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $category = $result->fetch_assoc();
    
    // Delete the category
    $sql = "DELETE FROM categories WHERE category_id = '$category_id'";
    
    if ($conn->query($sql) === TRUE) {
        // If category had an image, delete it from uploads folder
        if ($category['image']) {
            $image_path = "../uploads/categories/" . $category['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        header("Location: ../admin/add-category.php?success=deleted");
    } else {
        header("Location: ../admin/add-category.php?error=delete_failed");
    }
} else {
    header("Location: ../admin/add-category.php?error=not_found");
}

$conn->close();
?>
