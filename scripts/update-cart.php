<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

try {
    $conn = require_once 'connection.php';
    $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
    $action = $_POST['action'] ?? '';
    $value = isset($_POST['value']) ? (int)$_POST['value'] : null;

    if ($cart_id <= 0) {
        throw new Exception('Invalid cart item');
    }

    // Get current quantity and stock
    $sql = "SELECT c.quantity, p.quantity as stock 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.cart_id = ? AND c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Cart item not found');
    }

    $item = $result->fetch_assoc();
    $new_quantity = $item['quantity'];

    switch($action) {
        case 'increase':
            $new_quantity = $item['quantity'] + 1;
            break;
        case 'decrease':
            $new_quantity = max(1, $item['quantity'] - 1);
            break;
        case 'set':
            $new_quantity = max(1, min($value, $item['stock']));
            break;
        default:
            throw new Exception('Invalid action');
    }

    if ($new_quantity > $item['stock']) {
        throw new Exception('Not enough stock available');
    }

    $update_sql = "UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("iii", $new_quantity, $cart_id, $_SESSION['user_id']);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to update cart');
    }

    // Update cart count in session
    $count_sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $count_result = $stmt->get_result()->fetch_assoc();
    $_SESSION['cart_count'] = $count_result['count'] ?? 0;

    echo json_encode([
        'success' => true,
        'cart_count' => $_SESSION['cart_count'],
        'message' => 'Cart updated successfully'
    ]);

} catch (Exception $e) {
    error_log('Cart Update Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} 