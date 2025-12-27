<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

$conn = require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];

    try {
        // Start transaction
        $conn->begin_transaction();

        // Get order items to return to inventory
        $items_sql = "SELECT product_id, quantity FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($items_sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Return items to inventory
        foreach ($order_items as $item) {
            $update_inventory = "UPDATE products 
                               SET quantity = quantity + ? 
                               WHERE product_id = ?";
            $stmt = $conn->prepare($update_inventory);
            $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
            $stmt->execute();
        }

        // Delete payment proof if exists
        $payment_sql = "SELECT payment_proof FROM orders WHERE order_id = ?";
        $stmt = $conn->prepare($payment_sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();

        if ($order && $order['payment_proof']) {
            $payment_file = "../uploads/payments/" . $order['payment_proof'];
            if (file_exists($payment_file)) {
                unlink($payment_file);
            }
        }

        // Delete order items first (due to foreign key constraint)
        $delete_items = "DELETE FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($delete_items);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        // Delete the order
        $delete_order = "DELETE FROM orders WHERE order_id = ?";
        $stmt = $conn->prepare($delete_order);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        // Commit transaction
        $conn->commit();

        header("Location: ../admin/all-orders.php?success=order_deleted");
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        error_log("Error deleting order: " . $e->getMessage());
        header("Location: ../admin/all-orders.php?error=delete_failed");
        exit();
    }
} else {
    header("Location: ../admin/all-orders.php");
    exit();
}

$conn->close();
?>