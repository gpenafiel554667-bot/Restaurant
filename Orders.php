<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// GET all orders with JOIN
if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->query("
        SELECT 
            o.order_id,
            o.customer_id,
            o.item_id,
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
            m.dish_name,
            m.price,
            o.quantity,
            (m.price * o.quantity) AS total,
            o.order_date
        FROM Orders o
        JOIN Customers c ON o.customer_id = c.customer_id
        JOIN MenuItems m ON o.item_id = m.item_id
        ORDER BY o.order_id DESC
    ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// POST - Place new order
if ($method === 'POST' && $action === 'add') {
    $data        = json_decode(file_get_contents('php://input'), true);
    $customer_id = intval($data['customer_id'] ?? 0);
    $item_id     = intval($data['item_id'] ?? 0);
    $quantity    = intval($data['quantity'] ?? 1);

    if (!$customer_id || !$item_id || $quantity < 1) {
        echo json_encode(['error' => 'Customer, menu item, and quantity are required.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO Orders (customer_id, item_id, order_date, quantity) VALUES (?, ?, NOW(), ?)");
    $stmt->execute([$customer_id, $item_id, $quantity]);
    echo json_encode(['success' => true, 'order_id' => $pdo->lastInsertId()]);
    exit;
}

// POST - Edit order
if ($method === 'POST' && $action === 'edit') {
    $data        = json_decode(file_get_contents('php://input'), true);
    $id          = intval($data['order_id'] ?? 0);
    $customer_id = intval($data['customer_id'] ?? 0);
    $item_id     = intval($data['item_id'] ?? 0);
    $quantity    = intval($data['quantity'] ?? 1);

    if (!$id || !$customer_id || !$item_id || $quantity < 1) {
        echo json_encode(['error' => 'All fields are required.']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE Orders SET customer_id=?, item_id=?, quantity=? WHERE order_id=?");
    $stmt->execute([$customer_id, $item_id, $quantity, $id]);
    echo json_encode(['success' => true]);
    exit;
}

// DELETE - Remove order
if ($method === 'DELETE' && $action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { echo json_encode(['error' => 'Invalid ID']); exit; }

    $stmt = $pdo->prepare("DELETE FROM Orders WHERE order_id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Invalid request']);
?>