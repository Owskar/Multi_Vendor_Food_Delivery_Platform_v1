<?php
session_start();
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ensure cart is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: home.php");
    exit();
}

// Get logged-in customer ID
$customer_id = $_SESSION['user_id'] ?? 1; // Replace with your login session logic

$cart = $_SESSION['cart'];

// Fetch saved addresses for customer
$stmt_addr = $conn->prepare("SELECT * FROM addresses WHERE user_id=?");
$stmt_addr->bind_param("i", $customer_id);
$stmt_addr->execute();
$addresses_result = $stmt_addr->get_result();

// Group items by restaurant
$restaurants = [];
foreach ($cart as $item) {
    if (!isset($item['restaurant_id'])) continue;
    $restaurants[$item['restaurant_id']][] = $item;
}

// Allowed ENUM values
$allowed_payment_methods = ['cod', 'card', 'upi', 'net_banking'];
$allowed_statuses = ['pending','preparing','out_for_delivery','delivered','cancelled'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address_id = $_POST['address_id'] ?? null;
    $payment_method = strtolower(trim($_POST['payment_method'] ?? 'cod'));
    if (!in_array($payment_method, $allowed_payment_methods)) {
        die("Invalid payment method selected.");
    }

    $order_ids = [];
    $conn->begin_transaction();
    try {
        foreach ($restaurants as $restaurant_id => $items) {
            $total_amount = 0;
            foreach ($items as $it) $total_amount += $it['price'] * $it['quantity'];

            $status = 'pending';

            // Insert order
            $stmt_order = $conn->prepare("
                INSERT INTO orders (customer_id, restaurant_id, total_amount, payment_method, status)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt_order->bind_param("iidss", $customer_id, $restaurant_id, $total_amount, $payment_method, $status);
            $stmt_order->execute();
            $order_id = $stmt_order->insert_id;

            // Insert order items
            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($items as $it) {
                $stmt_item->bind_param("iiid", $order_id, $it['item_id'], $it['quantity'], $it['price']);
                $stmt_item->execute();
            }

            // Insert payment placeholder
            $payment_status = 'success'; // Placeholder, you can update after actual payment
            $stmt_payment = $conn->prepare("INSERT INTO payments (order_id, customer_id, amount, status) VALUES (?, ?, ?, ?)");
            $stmt_payment->bind_param("iids", $order_id, $customer_id, $total_amount, $payment_status);
            $stmt_payment->execute();

            $order_ids[] = $order_id;
        }

        $conn->commit();

        // Save last order ID for success page
        $_SESSION['last_order_id'] = $order_ids[0];

        // Clear cart
        unset($_SESSION['cart']);

        // Redirect to order success
        header("Location: order_success.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Checkout failed: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {font-family: 'Montserrat', sans-serif; background-color:#f8f9fa;}
.card-hover:hover {transform:scale(1.02); transition:0.3s; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.sticky-footer {position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid #ddd;padding:10px; z-index:999;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/Food_Delivery/app/views/customer/home.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-success nav-link ms-3" href="/Food_Delivery/app/views/customer/home.php" data-toggle="tooltip" title="Go To Home"> <i class="fa-solid fa-house"></i> Home</a></li>

         <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php">Logout</a></li>

      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5 mb-5">
<h2 class="mb-4 text-center">Checkout</h2>

<form method="post">

<!-- Delivery Address -->
<div class="mb-4">
    <h5>Select Delivery Address</h5> 
    <button class="btn btn-outline-secondary"><a href="/Food_Delivery/app/views/customer/profile.php" style="text-decoration: none;color: black;"><i class="fa-solid fa-location-dot" style="color:black;"></i> Add New Address</a></button>

    <?php if($addresses_result->num_rows > 0): ?>
        <?php while($addr = $addresses_result->fetch_assoc()): ?>
        <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="address_id" value="<?= $addr['address_id'] ?>" required>
            <label class="form-check-label">
                <?= htmlspecialchars($addr['address_line']) ?>, <?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> - <?= htmlspecialchars($addr['zip_code']) ?>
            </label>
           
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-danger">No saved addresses found. Please <a href="/Food_Delivery/app/views/customer/profile.php">add an address</a> first.</p>
    <?php endif; ?>
</div>

<!-- Payment Method -->
<div class="mb-4">
    <h5>Select Payment Method</h5>
    <?php foreach($allowed_payment_methods as $method): ?>
    <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="payment_method" value="<?= $method ?>" <?= $method=='cod'?'checked':'' ?>>
        <label class="form-check-label"><?= strtoupper($method) ?></label>
    </div>
    <?php endforeach; ?>
</div>

<!-- Cart Items -->
<?php foreach($restaurants as $restaurant_id => $items): ?>
<div class="mb-4">
    <h5>Restaurant: <?= htmlspecialchars($items[0]['restaurant_name'] ?? "Restaurant #$restaurant_id") ?></h5>
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Item</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $sub_total = 0; ?>
                <?php foreach($items as $it): ?>
                <tr>
                    <td><img src="<?= $base_url ?>public/assets/images/<?= $it['image'] ?>" style="width:80px;height:60px;object-fit:cover;"></td>
                    <td><?= htmlspecialchars($it['name']) ?></td>
                    <td>₹<?= $it['price'] ?></td>
                    <td><?= $it['quantity'] ?></td>
                    <td>₹<?= $it['price'] * $it['quantity'] ?></td>
                </tr>
                <?php $sub_total += $it['price'] * $it['quantity']; ?>
                <?php endforeach; ?>
                <tr>
                    <th colspan="4" class="text-end">Restaurant Total:</th>
                    <th>₹<?= $sub_total ?></th>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endforeach; ?>

<!-- Total Amount -->
<?php
$total_amount = 0;
foreach($cart as $it) $total_amount += $it['price'] * $it['quantity'];
?>
<h4 class="text-end mb-4">Grand Total: ₹<?= $total_amount ?></h4>

<div class="text-end mb-5">
    <button type="submit" class="btn btn-success btn-lg">Place Order</button>
</div>

</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
