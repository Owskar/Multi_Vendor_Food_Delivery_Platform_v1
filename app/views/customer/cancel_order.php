<?php
session_start();
require_once '../../models/Order.php'; // adjust the path if needed

use App\Models\Order;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = (int) $_POST['order_id'];
    $user_id = (int) $_SESSION['user_id'];

    $orderModel = new Order();
    $result = $orderModel->cancelOrder($order_id, $user_id);

    if ($result > 0) {
        header("Location: my_order.php?msg=cancel_success");
    } else {
        header("Location: my_order.php?msg=cancel_failed");
    }
    exit;
} else {
    header("Location: my_order.php");
    exit;
}
