<?php
session_start();
require __DIR__ . '/../../config/config.php';
require __DIR__ . '/../../helpers/Database.php';
require __DIR__ . '/../../models/Order.php';
require __DIR__ . '/../vendor/autoload.php';  
use App\Helpers\Database;
use App\Models\Order;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$order_id = $_POST['order_id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$order_id || !$status) {
    echo json_encode(['success' => false, 'message' => 'Order ID and status are required']);
    exit;
}

// Validate status
$valid_statuses = ['pending','preparing','out_for_delivery','delivered','cancelled','assigned'];
if (!in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit;
}

// Connect to DB
$db = new Database();
$conn = $db->connect();

$orderModel = new Order($conn);
$success = $orderModel->updateStatus((int)$order_id, $status);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Order status updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
}
