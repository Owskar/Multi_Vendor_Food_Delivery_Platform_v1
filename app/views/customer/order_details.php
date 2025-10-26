<?php
session_start();
require __DIR__ . '/../../config/config.php';
require __DIR__ . '/../../helpers/Database.php';
require __DIR__ . '/../../models/Order.php';

use App\Helpers\Database;
use App\Models\Order;

if (!isset($_SESSION['user_id'])) {
    header("Location: /Food_Delivery/public/login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    header("Location: /Food_Delivery/app/views/customer/my_orders.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$orderModel = new Order($conn);
$order_id = (int) $_GET['order_id'];
$order = $orderModel->getOrderDetails($order_id);

if (!$order) {
    die("Order not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Order Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
.card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; }
.card-header { background-color: #0d6efd; color: white; font-weight: 500; }
.table thead th { background-color: #0d6efd; color: white; }
.table tbody tr:nth-child(even) { background-color: #f2f2f2; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/app/views/customer/home.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-success nav-link ms-3" href="/Food_Delivery/app/views/customer/home.php" data-toggle="tooltip" title="Go To Home"> <i class="fa-solid fa-house"></i> Home</a></li>

         <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php">Logout</a></li>

      </ul>
    </div>
  </div>
</nav>
<div class="container my-5">
    <h2 class="text-center mb-4"><i class="fa-solid fa-receipt me-2"></i>Order Details</h2>

    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-store me-2"></i>Restaurant Info
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($order['restaurant_name']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($order['restaurant_address']) ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-user me-2"></i>Customer Info
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-clock me-2"></i>Order Info
        </div>
        <div class="card-body">
            <p><strong>Order ID:</strong> <?= $order['order_id'] ?></p>
            <p><strong>Order Time:</strong> <?= date('d M Y, H:i', strtotime($order['order_time'])) ?></p>
            <p><strong>Delivery Time:</strong> <?= $order['delivery_time'] ? date('d M Y, H:i', strtotime($order['delivery_time'])) : 'Pending' ?></p>
            <p><strong>Payment Method:</strong> <?= ucfirst($order['payment_method']) ?></p>
            <p><strong>Status:</strong> 
                <span class="badge bg-<?= $order['status']=='delivered' ? 'success' : ($order['status']=='pending' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst($order['status']) ?>
                </span>
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-utensils me-2"></i>Order Items
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Price (₹)</th>
                        <th>Total (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count=1; $total_amount=0; foreach ($order['items'] as $item): ?>
                    <?php $item_total = $item['quantity'] * $item['price']; $total_amount += $item_total; ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= htmlspecialchars($item['description']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'],2) ?></td>
                        <td><?= number_format($item_total,2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total Amount</strong></td>
                        <td><strong>₹<?= number_format($total_amount,2) ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="/Food_Delivery/app/views/customer/my_orders.php" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to Orders
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
