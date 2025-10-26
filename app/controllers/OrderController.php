<?php
namespace App\Controllers;

use App\Helpers\Database;
use App\Models\Order;

class OrderController {
    public function viewOrderDetails($order_id) {
        $db = new Database();
        $conn = $db->connect();

        $orderModel = new Order($conn);
        $order = $orderModel->getOrderDetails($order_id);

        if (!$order) {
            die("Order not found.");
        }

        include __DIR__ . "/Food_Delivery/app/views/restaurant/order_details.php";
    }
    // Update order status endpoint
    public function updateOrderStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $order_id = $_POST['order_id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($order_id && $status) {
                $updated = $this->order->updateStatus($order_id, $status);
                if ($updated) {
                    echo json_encode(['success' => true, 'message' => 'Order status updated']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to update status']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid request']);
            }
        }
    }
}
