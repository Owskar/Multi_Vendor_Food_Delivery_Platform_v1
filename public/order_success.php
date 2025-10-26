<?php
session_start();
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ensure last_order_id is set
if (!isset($_SESSION['last_order_id'])) {
    header("Location: /Food_Delivery/app/views/customer/home.php");
    exit;
}

$last_order_id = (int) $_SESSION['last_order_id'];

// Fetch user info
$user_stmt = $conn->prepare("
    SELECT u.name, u.email 
    FROM users u
    JOIN orders o ON u.user_id = o.customer_id
    WHERE o.order_id = ?
    LIMIT 1
");
$user_stmt->bind_param("i", $last_order_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Prepare containers
$orders = [];       // grouped items by restaurant name
$restaurants = [];  // restaurant totals for page display
$total_amount = 0.00;

// ---- new logic: try to fetch items across the same checkout (multiple orders) ----
// First get meta for the last order: customer_id and order_time
$meta_stmt = $conn->prepare("SELECT customer_id, order_time FROM orders WHERE order_id = ? LIMIT 1");
$meta_stmt->bind_param("i", $last_order_id);
$meta_stmt->execute();
$meta_res = $meta_stmt->get_result();
$meta = $meta_res->fetch_assoc();

$customer_id = null;
$order_time = null;
if ($meta) {
    $customer_id = (int) $meta['customer_id'];
    $order_time = $meta['order_time']; // string like "YYYY-MM-DD HH:MM:SS"
}

// If we have a customer_id and order_time, look for orders placed in a small window around that time
if ($customer_id && $order_time) {
    // 5 minutes window (adjust if you need larger window)
    $start_time = date('Y-m-d H:i:s', strtotime($order_time) - 300);
    $end_time   = date('Y-m-d H:i:s', strtotime($order_time) + 300);

    $order_items_stmt = $conn->prepare("
        SELECT r.name AS restaurant_name, 
               m.name AS menu_name, 
               oi.quantity, 
               oi.price
        FROM order_items oi
        JOIN menu_items m ON oi.item_id = m.item_id
        JOIN orders o ON oi.order_id = o.order_id
        JOIN restaurants r ON o.restaurant_id = r.restaurant_id
        WHERE o.customer_id = ?
          AND o.order_time BETWEEN ? AND ?
        ORDER BY r.name, oi.order_id
    ");
    $order_items_stmt->bind_param("iss", $customer_id, $start_time, $end_time);
    $order_items_stmt->execute();
    $order_items_result = $order_items_stmt->get_result();
} else {
    // fallback: fetch items from the single order only
    $order_items_stmt = $conn->prepare("
        SELECT r.name AS restaurant_name, 
               m.name AS menu_name, 
               oi.quantity, 
               oi.price
        FROM order_items oi
        JOIN menu_items m ON oi.item_id = m.item_id
        JOIN orders o ON oi.order_id = o.order_id
        JOIN restaurants r ON o.restaurant_id = r.restaurant_id
        WHERE oi.order_id = ?
        ORDER BY r.name
    ");
    $order_items_stmt->bind_param("i", $last_order_id);
    $order_items_stmt->execute();
    $order_items_result = $order_items_stmt->get_result();
}

// Populate $orders and $restaurants from item rows if any
if ($order_items_result && $order_items_result->num_rows > 0) {
    while ($item = $order_items_result->fetch_assoc()) {
        $restaurantName = $item['restaurant_name'] ?? 'Unknown';
        $menuName = $item['menu_name'] ?? '';
        $quantity = (int) ($item['quantity'] ?? 0);
        $price = (float) ($item['price'] ?? 0.0);
        $item_total = $quantity * $price;

        // group items by restaurant name for the email table
        $orders[$restaurantName][] = [
            'menu_name' => $menuName,
            'quantity' => $quantity,
            'price' => $price,
            'item_total' => $item_total
        ];

        // restaurant totals for page
        if (!isset($restaurants[$restaurantName])) {
            $restaurants[$restaurantName] = ['name' => $restaurantName, 'total' => 0.00];
        }
        $restaurants[$restaurantName]['total'] += $item_total;

        // overall total
        $total_amount += $item_total;
    }
}

// If we found no item rows (edge case), fall back to fetching order totals (keeps original behavior)
if (empty($orders)) {
    if ($customer_id && $order_time) {
        // try to fetch all orders totals for the same customer/time window
        $totals_stmt = $conn->prepare("
            SELECT o.order_id, o.total_amount, r.name AS restaurant_name
            FROM orders o
            JOIN restaurants r ON o.restaurant_id = r.restaurant_id
            WHERE o.customer_id = ? 
              AND o.order_time BETWEEN ? AND ?
            ORDER BY o.order_id ASC
        ");
        $totals_stmt->bind_param("iss", $customer_id, $start_time, $end_time);
        $totals_stmt->execute();
        $totals_res = $totals_stmt->get_result();

        while ($row = $totals_res->fetch_assoc()) {
            $rname = $row['restaurant_name'] ?? 'Unknown';
            $amt = (float) ($row['total_amount'] ?? 0.0);
            if (!isset($restaurants[$rname])) {
                $restaurants[$rname] = ['name' => $rname, 'total' => 0.00];
            }
            $restaurants[$rname]['total'] += $amt;
            $total_amount += $amt;
        }
    } else {
        // last fallback: use original single-order or >= last_order_id logic
        $order_stmt = $conn->prepare("
            SELECT o.order_id, o.total_amount, o.restaurant_id, r.name AS restaurant_name, o.payment_method
            FROM orders o
            JOIN restaurants r ON o.restaurant_id = r.restaurant_id
            WHERE o.order_id >= ? 
            ORDER BY o.order_id ASC
        ");
        $order_stmt->bind_param("i", $last_order_id);
        $order_stmt->execute();
        $order_result = $order_stmt->get_result();

        while ($order = $order_result->fetch_assoc()) {
            $rname = $order['restaurant_name'] ?? 'Unknown';
            $amt = (float) ($order['total_amount'] ?? 0.0);
            if (!isset($restaurants[$rname])) {
                $restaurants[$rname] = ['name' => $rname, 'total' => 0.00];
            }
            $restaurants[$rname]['total'] += $amt;
            $total_amount += $amt;
        }
    }
}

// Build HTML table for email
if (!empty($orders)) {
    // full itemized table
    $table_html = "<table style='width:100%; border-collapse: collapse; font-family: Arial, sans-serif;'>";
    $table_html .= "<thead>
    <tr style='background:#28a745; color:white;'>
        <th style='border:1px solid #ddd; padding:8px; text-align:left;'>Restaurant</th>
        <th style='border:1px solid #ddd; padding:8px; text-align:left;'>Menu Item</th>
        <th style='border:1px solid #ddd; padding:8px; text-align:center;'>Quantity</th>
        <th style='border:1px solid #ddd; padding:8px; text-align:right;'>Amount (₹)</th>
    </tr>
    </thead><tbody>";

    $row_count = 0;
    foreach ($orders as $restaurant => $items) {
        foreach ($items as $item) {
            $amount = $item['item_total'];
            $bg_color = ($row_count % 2 == 0) ? "#f9f9f9" : "#ffffff";
            $table_html .= "<tr style='background-color:$bg_color;'>
                <td style='border:1px solid #ddd; padding:8px;'>" . htmlspecialchars($restaurant) . "</td>
                <td style='border:1px solid #ddd; padding:8px;'>" . htmlspecialchars($item['menu_name']) . "</td>
                <td style='border:1px solid #ddd; padding:8px; text-align:center;'>" . htmlspecialchars($item['quantity']) . "</td>
                <td style='border:1px solid #ddd; padding:8px; text-align:right;'>" . number_format($amount, 2) . "</td>
            </tr>";
            $row_count++;
        }
    }

    $table_html .= "<tr style='background:#f2f2f2;'>
        <td colspan='3' style='border:1px solid #ddd; padding:8px; text-align:right;'><strong>Total Amount</strong></td>
        <td style='border:1px solid #ddd; padding:8px; text-align:right;'><strong>₹" . number_format($total_amount, 2) . "</strong></td>
    </tr>";
    $table_html .= "</tbody></table>";
} else {
    // totals-only table (fallback)
    $table_html = "<table style='width:100%; border-collapse: collapse; font-family: Arial, sans-serif;'>";
    $table_html .= "<thead>
    <tr style='background:#28a745; color:white;'>
        <th style='border:1px solid #ddd; padding:8px; text-align:left;'>Restaurant</th>
        <th style='border:1px solid #ddd; padding:8px; text-align:right;'>Amount (₹)</th>
    </tr>
    </thead><tbody>";
    foreach ($restaurants as $rname => $r) {
        $table_html .= "<tr>
            <td style='border:1px solid #ddd; padding:8px;'>" . htmlspecialchars($r['name']) . "</td>
            <td style='border:1px solid #ddd; padding:8px; text-align:right;'>" . number_format($r['total'], 2) . "</td>
        </tr>";
    }
    $table_html .= "<tr style='background:#f2f2f2;'>
        <td style='border:1px solid #ddd; padding:8px; text-align:right;'><strong>Total Amount</strong></td>
        <td style='border:1px solid #ddd; padding:8px; text-align:right;'><strong>₹" . number_format($total_amount, 2) . "</strong></td>
    </tr>";
    $table_html .= "</tbody></table>";
}

// Send email
if ($user && !empty($user['email'])) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ltest9420@gmail.com'; // Replace
        $mail->Password = 'menezzlajzmcbcdq';   // Replace with app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ltest9420@gmail.com', 'Food Delivery');
        $mail->addAddress($user['email'], $user['name']);
        $mail->isHTML(true);
        $mail->Subject = "Order Placed Successfully!";

        $mail->Body = "
<html>
<head>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css'>
<meta name='viewport' content='width=device-width, initial-scale=1'>
</head>
<body style='font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;'>
    <div style='max-width:600px; margin:auto; background:white; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); padding:20px;'>
   <div style='width:90px; height:90px; background:#28a745; display:flex; align-items:center; justify-content:center; border-radius:50%; margin:0 auto 20px;'>
    <span style='font-size:35px;margin-left: 23px;margin-top:15px;'>&#10004;</span>
</div>


        <h2 style='color:#28a745; text-align:center;'>Order Confirmed!</h2>
        <p>Hi <strong>" . htmlspecialchars($user['name']) . "</strong>,</p>
        <p>Thank you for your order. Your order has been successfully placed.</p>
        <hr>
        $table_html
        <hr>
        <p>We'll notify you once your food is on its way.</p>
        <p style='color:#555;'>Warm regards,<br><strong>Food Delivery Team</strong></p>
        <div style='text-align:center; margin-top:20px;'>
            <a href='https://yourwebsite.com/home.php' 
               style='background-color:#0d6efd; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; font-weight:bold;'>
               <span style='font-size:20px;'>&#128666;</span> Track Your Order</a>
        </div>
    </div>
</body>
</html>
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}");
    }
}

// Clear last_order_id session
unset($_SESSION['last_order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    background: linear-gradient(to right, #e8f5e9, #e3f2fd);
    font-family: 'Poppins', sans-serif;
}
.card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    background-color: white;
    padding: 30px;
    text-align: center;
}
.icon-circle {
    width: 90px;
    height: 90px;
    background-color: #28a745;
    color: white;
    font-size: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0 auto 20px;
}
.btn-home {
    background-color: #007bff;
    color: white;
    border-radius: 10px;
    padding: 10px 25px;
}
.btn-home:hover { background-color: #0056b3; }
h2 { color: #28a745; font-weight: 600; }
p { color: #555; }
@media (max-width: 768px) { .card { padding: 20px; } }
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
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8 col-sm-10">
      <div class="card">
        <div class="icon-circle mb-3">
          <i class="fa fa-check"></i>
        </div>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for your order. We’ve received it and are preparing your food.</p>
        <hr>
        <p><strong>Restaurant(s):</strong></p>
        <ul class="list-unstyled">
            <?php foreach($restaurants as $rest): ?>
                <li><?= htmlspecialchars($rest['name']) ?> - ₹<?= number_format($rest['total'],2) ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total Amount:</strong> ₹<?= number_format($total_amount,2) ?></p>
        <hr>
        <p>A confirmation email has been sent to <strong><?= htmlspecialchars($user['email']) ?></strong>.</p>
        <a href="/Food_Delivery/app/views/customer/home.php" class="btn btn-home mt-3">
          <i class="fa fa-home me-2"></i>Back to Home
        </a>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
