<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// GET all menu items
if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->query("SELECT * FROM MenuItems ORDER BY item_id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// POST - Add new menu item
if ($method === 'POST' && $action === 'add') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $dish     = trim($data['dish_name'] ?? '');
    $price    = floatval($data['price'] ?? 0);
    $category = trim($data['category'] ?? '');

    if (!$dish || $price <= 0) {
        echo json_encode(['error' => 'Dish name and valid price are required.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO MenuItems (dish_name, price, category) VALUES (?, ?, ?)");
    $stmt->execute([$dish, $price, $category ?: null]);
    echo json_encode(['success' => true, 'item_id' => $pdo->lastInsertId()]);
    exit;
}

// POST - Edit menu item
if ($method === 'POST' && $action === 'edit') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $id       = intval($data['item_id'] ?? 0);
    $dish     = trim($data['dish_name'] ?? '');
    $price    = floatval($data['price'] ?? 0);
    $category = trim($data['category'] ?? '');

    if (!$id || !$dish || $price <= 0) {
        echo json_encode(['error' => 'ID, dish name and valid price are required.']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE MenuItems SET dish_name=?, price=?, category=? WHERE item_id=?");
    $stmt->execute([$dish, $price, $category ?: null, $id]);
    echo json_encode(['success' => true]);
    exit;
}

// DELETE - Remove menu item
if ($method === 'DELETE' && $action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { echo json_encode(['error' => 'Invalid ID']); exit; }

    $stmt = $pdo->prepare("DELETE FROM MenuItems WHERE item_id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Invalid request']);
?>