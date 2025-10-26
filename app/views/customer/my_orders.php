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

$db = new Database();
$conn = $db->connect();

$orderModel = new Order($conn);
$user_id = $_SESSION['user_id'];
$orders = $orderModel->getUserOrders($user_id); // Create this function in Order.php if not present
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Customer Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Buda:wght@300&display=swap" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }
    .order-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .order-card:hover {
        transform: scale(1.01);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .order-header {
        background-color: #0d6efd;
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 12px 20px;
    }
    .order-item {
        border-bottom: 1px solid #eee;
        padding: 8px 0;
    }
    .badge-status {
        font-size: 0.9rem;
    }
    .footer-link {
        text-decoration: none;
        color: #0d6efd;
    }
    .footer-link:hover {
        text-decoration: underline;
    }
    .qt:hover {
  box-shadow: inset 100px 0 0 0 #68d654e7;
  background-color: #68d654e7;
  color:white;
}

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
<div class="container mt-5">
    <h2 class="text-center mb-4"><i class="fa-solid fa-bag-shopping me-2"></i>My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="text-center mt-5">
            <i class="fa-solid fa-utensils fa-3x text-muted mb-3"></i>
            <h5>You haven't placed any orders yet.</h5>
            <a href="/Food_Delivery/app/views/customer/home.php" class="btn btn-primary mt-3">
                <i class="fa-solid fa-house me-1"></i> Browse Restaurants
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card order-card">
                        <div class="order-header">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-store me-2"></i><?= htmlspecialchars($order['restaurant_name']) ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <p><i class="fa-solid fa-receipt me-2 text-primary"></i><strong>Order ID:</strong> <?= $order['order_id'] ?></p>
                             <p><i class="fa-solid fa-utensils  me-2 text-warning"></i><strong>Ordered Menu:</strong> <?= $order['items'] ?></p>
                            <p class="qt" style="font-family: Buda, serif;font-weight: 700;color:green;"><i>Here Q refers to Quantity</i></p>
                            <p><i class="fa-solid fa-calendar-days me-2 text-success"></i><strong>Date:</strong> <?= $order['order_time'] ?></p>
                            <p><i class="fa-solid fa-wallet me-2 text-warning"></i><strong>Payment:</strong> <?= ucfirst($order['payment_method']) ?></p>
                            <p><i class="fa-solid fa-circle-info me-2 text-info"></i><strong>Status:</strong>
                                <span class="badge bg-<?= $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'secondary') ?> badge-status">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </p>
                            <hr>
                            <p class="text-end fw-bold">Total: ₹<?= number_format($order['total_amount'], 2) ?></p>
                            <div class="d-flex justify-content-between">
                                <a href="/Food_Delivery/app/views/customer/order_details.php?order_id=<?= $order['order_id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fa-solid fa-eye me-1"></i> View Details
                                </a>
                   
                                <a href="/Food_Delivery/app/views/customer/support.php" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-headset me-1"></i> Help
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
