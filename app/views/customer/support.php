<?php
session_start();
require __DIR__ . '/../../config/config.php';
require __DIR__ . '/../../helpers/Database.php';

use App\Helpers\Database;

if (!isset($_SESSION['user_id'])) {
    header("Location: /Food_Delivery/public/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $order_id = !empty($_POST['order_id']) ? (int) $_POST['order_id'] : null;

    if ($message === '') {
        $error = "Please enter your message.";
    } else {
        $stmt = $conn->prepare("INSERT INTO support_requests (user_id, order_id, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $user_id, $order_id, $subject, $message);

        if ($stmt->execute()) {
            $success = "Your support request has been submitted successfully.";
        } else {
            $error = "Failed to submit your request. Please try again.";
        }
    }
}

// Fetch user's previous orders for optional linking
$orders = [];
$orderStmt = $conn->prepare("SELECT order_id, order_time, total_amount FROM orders WHERE customer_id = ? ORDER BY order_time DESC");
$orderStmt->bind_param("i", $user_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
while ($row = $orderResult->fetch_assoc()) {
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Customer Support</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
.card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.card-header { background-color: #0d6efd; color: white; font-weight: 500; }
textarea { resize: none; }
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
    <h2 class="text-center mb-4"><i class="fa-solid fa-headset me-2"></i>Customer Support</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header"><i class="fa-solid fa-envelope me-2"></i>Submit a Support Request</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject (optional)</label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="Enter a subject">
                </div>
                <div class="mb-3">
                    <label for="order_id" class="form-label">Order (optional)</label>
                    <select name="order_id" id="order_id" class="form-select">
                        <option value="">Select an order</option>
                        <?php foreach ($orders as $order): ?>
                            <option value="<?= $order['order_id'] ?>">Order #<?= $order['order_id'] ?> - <?= date('d M Y', strtotime($order['order_time'])) ?> - ₹<?= number_format($order['total_amount'],2) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="Enter your message here" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane me-1"></i>Submit</button>
            </form>
        </div>
    </div>

    <h4 class="mb-3">Previous Support Requests</h4>
    <div class="row g-3">
        <?php
        $supportStmt = $conn->prepare("SELECT sr.*, o.order_id FROM support_requests sr LEFT JOIN orders o ON sr.order_id = o.order_id WHERE sr.user_id = ? ORDER BY sr.created_at DESC");
        $supportStmt->bind_param("i", $user_id);
        $supportStmt->execute();
        $supportResult = $supportStmt->get_result();
        while ($sr = $supportResult->fetch_assoc()):
        ?>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-ticket me-2"></i>
                    <?= $sr['subject'] ? htmlspecialchars($sr['subject']) : 'General Inquiry' ?>
                    <span class="badge bg-<?= $sr['status']=='Pending' ? 'warning' : ($sr['status']=='Resolved' ? 'success' : 'info') ?> float-end"><?= $sr['status'] ?></span>
                </div>
                <div class="card-body">
                    <p><?= nl2br(htmlspecialchars($sr['message'])) ?></p>
                    <?php if ($sr['order_id']): ?>
                        <p class="mb-0"><strong>Order:</strong> #<?= $sr['order_id'] ?></p>
                    <?php endif; ?>
                    <p class="text-muted mt-2"><small>Submitted on <?= date('d M Y, H:i', strtotime($sr['created_at'])) ?></small></p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
