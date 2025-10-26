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
    header("Location: /Food_Delivery/app/views/restaurant/my_orders.php");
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

// Define order steps for timeline/status update
$orderSteps = [
    'pending' => 'Order Placed',
    'accepted' => 'Accepted',
    'assigned' => 'Partner Assigned',
    'picked_up' => 'Picked Up',
    'en_route' => 'En Route',
    'delivered' => 'Delivered'
];
$currentStatus = strtolower($order['status']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Order #<?= htmlspecialchars($order['order_id']); ?> Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { background-color: #f5f9ff; font-family: "Segoe UI", Arial, sans-serif; }
.card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
.card-header { background-color: #007bff; color: #fff; border-top-left-radius: 12px; border-top-right-radius: 12px; }
.section-title { border-left: 4px solid #007bff; padding-left: 8px; font-weight: 600; margin-bottom: 10px; }
.status-badge { padding: 6px 12px; border-radius: 6px; font-size: 0.9rem; }
.status-pending { background: #ffc107; color: #212529; }
.status-completed { background: #28a745; color: #fff; }
.status-cancelled { background: #dc3545; color: #fff; }
.table thead { background-color: #eaf2ff; }
.food-img { width: 150px; height: 100px; border-radius: 10px; object-fit: cover; }
@media (max-width: 768px) { .food-img { width: 80px; height: 90px; } h4 { font-size: 1.2rem; } }
.total-box { background: #f1f8ff; border-radius: 10px; padding: 15px; }
.timeline { list-style: none; padding-left: 0; position: relative; margin-top: 20px; }
.timeline::before { content: ''; position: absolute; left: 20px; top: 0; bottom: 0; width: 4px; background: #0d6efd; border-radius: 2px; }
.timeline-item { padding-left: 60px; position: relative; margin-bottom: 30px; }
.timeline-item::before { content: ''; position: absolute; left: 12px; width: 16px; height: 16px; background: #0d6efd; border-radius: 50%; top: 0; }
.timeline-item.completed::before { background: #198754; }
.timeline-item.completed { color: #198754; font-weight: bold; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/Food_Delivery/app/views/restaurant/dashboard.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-success nav-link ms-3" href="/Food_Delivery/app/views/restaurant/dashboard.php"> <i class="fa-solid fa-house"></i> Home</a></li>
          <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container" style="max-width: 1100px; margin-top: 30px; margin-bottom: 40px;">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="mb-0">Order #<?= htmlspecialchars($order['order_id']); ?></h4>
            <span class="status-badge
                <?php
                    echo match ($currentStatus) {
                        'completed','delivered' => 'status-completed',
                        'cancelled' => 'status-cancelled',
                        default => 'status-pending'
                    };
                ?>">
                <?= htmlspecialchars($order['status']); ?>
            </span>
        </div>

        <div class="card-body">
            <!-- Restaurant Info -->
            <div class="mb-4">
                <p class="section-title">Restaurant Details</p>
                <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['restaurant_name']); ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($order['restaurant_address']); ?></p>
            </div>

            <!-- Customer Info -->
            <div class="mb-4">
                <p class="section-title">Customer Details</p>
                <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']); ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']); ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']); ?></p>
            </div>

            <!-- Order Info -->
            <div class="mb-4">
                <p class="section-title">Order Information</p>
                <p class="mb-1"><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']); ?></p>
                <p class="mb-1"><strong>Order Time:</strong> <?= date("d M Y, h:i A", strtotime($order['order_time'])); ?></p>
                <?php if (!empty($order['delivery_time'])): ?>
                    <p><strong>Delivery Time:</strong> <?= date("d M Y, h:i A", strtotime($order['delivery_time'])); ?></p>
                <?php endif; ?>
            </div>

            <!-- Ordered Items -->
            <p class="section-title">Ordered Items</p>
            <div class="table-responsive mb-3">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Price (₹)</th>
                            <th>Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $grand_total = 0;
                        foreach ($order['items'] as $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $grand_total += $subtotal;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($item['image_url'])): ?>
                                        <img src="/Food_Delivery/public/assets/images/<?= htmlspecialchars($item['image_url']); ?>" class="food-img me-2" alt="Food">
                                    <?php endif; ?>
                                    <?= htmlspecialchars($item['item_name']); ?>
                                </div>
                            </td>
                            <td style="max-width: 250px;"><?= htmlspecialchars($item['description']); ?></td>
                            <td><?= (int)$item['quantity']; ?></td>
                            <td><?= number_format($item['price'], 2); ?></td>
                            <td><?= number_format($subtotal, 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Grand Total -->
            <div class="total-box d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Grand Total</h5>
                <h5 class="text-primary mb-0">₹<?= number_format($grand_total, 2); ?></h5>
            </div>

            <!-- Order Timeline -->
            <div class="mb-4">
                <p class="section-title">Order Progress</p>
                <ul class="timeline">
                    <?php foreach ($orderSteps as $key=>$label):
                        $completed = array_search($key, array_keys($orderSteps)) <= array_search($currentStatus, array_keys($orderSteps));
                    ?>
                    <li class="timeline-item <?= $completed ? 'completed' : '' ?>"><?= $label ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Update Status Dropdown -->
            <div class="mb-4">
                <p class="section-title">Update Status</p>
                <select id="statusSelect" class="form-select w-50 mb-2">
                    <?php foreach ($orderSteps as $key=>$label): ?>
                        <option value="<?= $key ?>" <?= $key==$currentStatus?'selected':'' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" id="updateStatusBtn"><i class="fa fa-save"></i> Update Status</button>
                <div id="updateMsg" class="mt-2"></div>
            </div>

            <div class="text-center mt-3">
                <a href="/Food_Delivery/app/views/restaurant/my_orders.php" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to Orders
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const orderId = <?= $order['order_id'] ?>;

document.getElementById('updateStatusBtn').addEventListener('click', ()=>{
    const status = document.getElementById('statusSelect').value;
    fetch('/Food_Delivery/public/ajax_update_status.php', {
        method:'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body: `order_id=${orderId}&status=${status}`
    })
    .then(res=>res.json())
    .then(data=>{
        const msg = document.getElementById('updateMsg');
        if(data.success){
            msg.innerHTML = '<span class="text-success">'+data.message+'</span>';
            setTimeout(()=>location.reload(), 1000);
        }else{
            msg.innerHTML = '<span class="text-danger">'+data.message+'</span>';
        }
    })
    .catch(err=>console.error(err));
});
</script>

</body>
</html>
