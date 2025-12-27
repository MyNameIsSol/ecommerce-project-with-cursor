<?php
session_start();
$conn = require_once 'connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Validate POST data
if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
    header("Location: ../admin/manage-order.php?error=" . urlencode("Missing required order data"));
    exit();
}

try {
    // Get and sanitize input
    $order_id = (int)$_POST['order_id'];
    $first_name = trim($_POST['first_name']); 
    $last_name = trim($_POST['last_name']);
    $total_amount = (float)$_POST['total_amount'];
    $status = $_POST['status'];
    $created_at = $_POST['created_at'];

    // Validate status
    $valid_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        throw new Exception("Invalid status provided");
    }

    // Start transaction
    $conn->begin_transaction();

    // Update order
    $sql = "UPDATE orders SET 
            first_name = ?,
            last_name = ?,
            total_amount = ?,
            status = ?,
            created_at = ?
            WHERE order_id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }

    $stmt->bind_param("ssdssi", 
        $first_name,
        $last_name,
        $total_amount,
        $status,
        $created_at,
        $order_id
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute update: " . $stmt->error);
    }

    if ($stmt->affected_rows === 0) {
        throw new Exception("No order found with ID: " . $order_id);
    }

    // If status is cancelled, return items to inventory
    if ($status === 'cancelled') {
        // Get order items
        $items_sql = "SELECT product_id, quantity FROM order_items WHERE order_id = ?";
        $items_stmt = $conn->prepare($items_sql);
        if (!$items_stmt) {
            throw new Exception("Failed to prepare items query: " . $conn->error);
        }
        $items_stmt->bind_param("i", $order_id);
        if (!$items_stmt->execute()) {
            throw new Exception("Failed to execute items query: " . $items_stmt->error);
        }
        $items = $items_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Return items to inventory
        foreach ($items as $item) {
            $update_inventory = "UPDATE products 
                               SET quantity = quantity + ? 
                               WHERE product_id = ?";
            $update_stmt = $conn->prepare($update_inventory);
            if (!$update_stmt) {
                throw new Exception("Failed to prepare inventory update: " . $conn->error);
            }
            $update_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
            if (!$update_stmt->execute()) {
                throw new Exception("Failed to update inventory: " . $update_stmt->error);
            }
        }
    }

    // Commit transaction
    $conn->commit();

    // Set success message and redirect
    header("Location: ../admin/manage-order.php?id=" . $order_id . "&success=Order updated successfully!");
    exit();

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    error_log("Error in manage-order-script.php: " . $e->getMessage());
    header("Location: ../admin/manage-order.php?id=" . $order_id . "&error=" . urlencode($e->getMessage()));
    exit();
}

$conn->close();
?>
