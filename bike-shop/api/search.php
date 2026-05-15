<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$q = sanitize($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode(['results'=>[]]); exit; }

$like = "%$q%";
$stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE name LIKE ? OR brand LIKE ? OR category LIKE ? LIMIT 8");
$stmt->bind_param("sss",$like,$like,$like); $stmt->execute();
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode(['results'=>$results]);