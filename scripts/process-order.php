<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['billing_info'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid session']);
    exit;
}

$conn = require_once 'connection.php';

try {
    // Start transaction
    $conn->begin_transaction();

    // Insert into orders table
    $order_sql = "INSERT INTO orders (
        user_id, 
        first_name, 
        last_name, 
        email, 
        phone, 
        address_1, 
        address_2, 
        city, 
        state, 
        country, 
        postcode, 
        order_note,
        total_amount,
        status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

    $stmt = $conn->prepare($order_sql);
    $stmt->bind_param(
        "isssssssssssd",
        $_SESSION['user_id'],
        $_SESSION['billing_info']['first_name'],
        $_SESSION['billing_info']['last_name'],
        $_SESSION['billing_info']['email'],
        $_SESSION['billing_info']['phone'],
        $_SESSION['billing_info']['address_1'],
        $_SESSION['billing_info']['address_2'],
        $_SESSION['billing_info']['city'],
        $_SESSION['billing_info']['state'],
        $_SESSION['billing_info']['country'],
        $_SESSION['billing_info']['postcode'],
        $_SESSION['billing_info']['order_note'],
        $_SESSION['order_total']
    );
    
    $stmt->execute();
    $order_id = $conn->insert_id;

    // Get cart items
    $cart_sql = "SELECT c.*, p.name, p.price 
                 FROM cart c 
                 JOIN products p ON c.product_id = p.product_id 
                 WHERE c.user_id = ?";
    $stmt = $conn->prepare($cart_sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Insert order items
    $items_sql = "INSERT INTO order_items (
        order_id, 
        product_id, 
        quantity, 
        price
    ) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($items_sql);

    foreach ($cart_items as $item) {
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();

        // Update product stock
        $update_stock = "UPDATE products 
                        SET quantity = quantity - ? 
                        WHERE product_id = ?";
        $stock_stmt = $conn->prepare($update_stock);
        $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $stock_stmt->execute();
    }

    // Handle payment proof upload
    if (isset($_FILES['payment_proof'])) {
        $file_extension = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = 'payment_' . $order_id . '_' . time() . '.' . $file_extension;
            $upload_path = '../uploads/payments/' . $file_name;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $upload_path)) {
                $update_sql = "UPDATE orders SET payment_proof = ? WHERE order_id = ?";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("si", $file_name, $order_id);
                $stmt->execute();
            }
        }
    }

    // Clear user's cart
    $clear_cart = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($clear_cart);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();

    // Clear cart count in session
    $_SESSION['cart_count'] = 0;

    // Commit transaction
    $conn->commit();

    // Store order ID in session
    $_SESSION['last_order_id'] = $order_id;

    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order placed successfully'
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    error_log('Order Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error processing order: ' . $e->getMessage()
    ]);
}