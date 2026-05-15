<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? $_GET['action'] ?? 'get';

function getCartCount($conn, $userId) {
    $s = $conn->prepare("SELECT SUM(quantity) as t FROM cart WHERE user_id=?");
    $s->bind_param("i",$userId); $s->execute();
    return (int)($s->get_result()->fetch_assoc()['t'] ?? 0);
}

function getCartTotal($conn, $userId) {
    $s = $conn->prepare("SELECT SUM(CASE WHEN p.is_flash_sale=1 AND p.flash_sale_price>0 THEN p.flash_sale_price ELSE p.price END * c.quantity) as t FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
    $s->bind_param("i",$userId); $s->execute();
    return (float)($s->get_result()->fetch_assoc()['t'] ?? 0);
}

if (!isLoggedIn()) {
    echo json_encode(['success'=>false,'message'=>'Please log in','redirect'=>BASE_PATH . '/login.php']);
    exit;
}

$userId = $_SESSION['user_id'];

switch ($action) {
    case 'add':
        $productId = (int)($input['product_id'] ?? 0);
        $qty = max(1, (int)($input['quantity'] ?? 1));
        if (!$productId) { echo json_encode(['success'=>false,'message'=>'Invalid product']); exit; }
        $p = $conn->prepare("SELECT id, stock FROM products WHERE id=?");
        $p->bind_param("i",$productId); $p->execute();
        $product = $p->get_result()->fetch_assoc();
        if (!$product) { echo json_encode(['success'=>false,'message'=>'Product not found']); exit; }
        if ($product['stock'] < $qty) { echo json_encode(['success'=>false,'message'=>'Insufficient stock']); exit; }
        $stmt = $conn->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity=quantity+?");
        $stmt->bind_param("iiii",$userId,$productId,$qty,$qty);
        if ($stmt->execute()) {
            echo json_encode(['success'=>true,'message'=>'Added to cart!','cart_count'=>getCartCount($conn,$userId)]);
        } else { echo json_encode(['success'=>false,'message'=>'Failed to add']); }
        break;

    case 'update':
        $itemId = (int)($input['item_id'] ?? 0);
        $qty = max(1, (int)($input['quantity'] ?? 1));
        $stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?");
        $stmt->bind_param("iii",$qty,$itemId,$userId); $stmt->execute();
        $subtotal = getCartTotal($conn,$userId);
        echo json_encode(['success'=>true,'cart_count'=>getCartCount($conn,$userId),'subtotal'=>$subtotal,'total'=>$subtotal+($subtotal>=2000?0:150)]);
        break;

    case 'remove':
        $itemId = (int)($input['item_id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
        $stmt->bind_param("ii",$itemId,$userId); $stmt->execute();
        $subtotal = getCartTotal($conn,$userId);
        echo json_encode(['success'=>true,'cart_count'=>getCartCount($conn,$userId),'subtotal'=>$subtotal,'total'=>$subtotal+($subtotal>=2000?0:150)]);
        break;

    case 'get':
    default:
        $stmt = $conn->prepare("SELECT c.id, c.quantity, p.id as product_id, p.name, p.brand, p.image, CASE WHEN p.is_flash_sale=1 AND p.flash_sale_price>0 THEN p.flash_sale_price ELSE p.price END as price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
        $stmt->bind_param("i",$userId); $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success'=>true,'items'=>$items,'cart_count'=>getCartCount($conn,$userId)]);
        break;
}