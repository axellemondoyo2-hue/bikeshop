<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'Please log in','redirect'=>BASE_PATH . '/login.php']); exit; }

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$productId = (int)($input['product_id'] ?? 0);
$userId = $_SESSION['user_id'];

$check = $conn->prepare("SELECT id FROM wishlist WHERE user_id=? AND product_id=?");
$check->bind_param("ii",$userId,$productId); $check->execute();
$exists = $check->get_result()->num_rows > 0;

if ($exists) {
    $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?")->bind_param("ii",$userId,$productId);
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii",$userId,$productId); $stmt->execute();
    echo json_encode(['success'=>true,'in_wishlist'=>false,'message'=>'Removed from wishlist']);
} else {
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id,product_id) VALUES (?,?)");
    $stmt->bind_param("ii",$userId,$productId); $stmt->execute();
    echo json_encode(['success'=>true,'in_wishlist'=>true,'message'=>'Added to wishlist!']);
}