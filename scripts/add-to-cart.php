<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

try {
    $conn = require_once 'connection.php';
    $user_id = $_SESSION['user_id'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    // Validate product_id
    if ($product_id <= 0) {
        throw new Exception('Invalid product ID');
    }

    // Check if product exists and is active
    $product_sql = "SELECT product_id FROM products WHERE product_id = ? AND status = 'active'";
    $stmt = $conn->prepare($product_sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product_result = $stmt->get_result();
    
    if ($product_result->num_rows === 0) {
        throw new Exception('Product not found or inactive');
    }

    // Check if product exists in cart
    $check_sql = "SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update quantity if product already in cart
        $cart_item = $result->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + 1;
        
        $update_sql = "UPDATE cart SET quantity = ? WHERE cart_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ii", $new_quantity, $cart_item['cart_id']);
        $success = $stmt->execute();
        
        if (!$success) {
            throw new Exception('Failed to update cart: ' . $conn->error);
        }
    } else {
        // Add new item to cart
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ii", $user_id, $product_id);
        $success = $stmt->execute();
        
        if (!$success) {
            throw new Exception('Failed to insert into cart: ' . $conn->error);
        }
    }

    // Get updated cart count
    $count_sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $count_result = $stmt->get_result()->fetch_assoc();
    $cart_count = $count_result['count'] ?? 0;

    // Update session cart count
    $_SESSION['cart_count'] = $cart_count;

    echo json_encode([
        'success' => true,
        'cart_count' => $cart_count,
        'message' => 'Product added to cart successfully'
    ]);

} catch (Exception $e) {
    error_log('Cart Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
} 