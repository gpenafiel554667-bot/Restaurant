<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// GET all customers
if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->query("SELECT * FROM Customers ORDER BY customer_id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// POST - Add new customer
if ($method === 'POST' && $action === 'add') {
    $data = json_decode(file_get_contents('php://input'), true);
    $first = trim($data['first_name'] ?? '');
    $last  = trim($data['last_name'] ?? '');
    $phone = trim($data['phone_number'] ?? '');

    if (!$first || !$last) {
        echo json_encode(['error' => 'First name and last name are required.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO Customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$first, $last, $phone ?: null]);
    echo json_encode(['success' => true, 'customer_id' => $pdo->lastInsertId()]);
    exit;
}

// DELETE - Remove customer
if ($method === 'DELETE' && $action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { echo json_encode(['error' => 'Invalid ID']); exit; }

    $stmt = $pdo->prepare("DELETE FROM Customers WHERE customer_id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Invalid request']);
?>