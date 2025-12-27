<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$conn = require_once 'connection.php';
$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;

$sql = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
$success = $stmt->execute();

// Update cart count in session
$count_sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($count_sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$count_result = $stmt->get_result()->fetch_assoc();
$_SESSION['cart_count'] = $count_result['count'] ?? 0;

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Item removed from cart' : 'Error removing item'
]); 