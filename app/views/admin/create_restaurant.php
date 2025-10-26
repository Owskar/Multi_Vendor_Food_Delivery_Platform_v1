<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) session_start();

// Optional: Show errors from form submission
$error = $error ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Restaurant</title>
<!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
     <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>
     <!-- Google Fonts CDN -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
    body { background-color: #f4f6f8; }
    .card { box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .form-header { font-size: 1.5rem; font-weight: 500; }
</style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card p-4">
                <div class="form-header mb-3"><i class="fas fa-utensils"></i> Add New Restaurant</div>

                 <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
                
                <form method="POST" action="/Food_Delivery/public/admin.php?action=create_restaurant">
                    <div class="mb-3">
                      <label for="user_id" class="form-label">Owner</label>
                        <!-- Simple input field for user ID -->
                       <input type="number" id="user_id" name="user_id" class="form-control" placeholder="Enter Owner ID" required>
                        </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Restaurant Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter restaurant name" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="address" id="address" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter contact number">
                    </div>

                    <div class="mb-3">
                        <label for="subscription_plan" class="form-label">Subscription Plan</label>
                            <select id="subscription_plan" name="subscription_plan" class="form-select" required>
                             <option value="">Select Plan</option>
                             <option value="1">Basic  (₹499.00)</option>
                             <option value="2">Standard (₹999.00)</option>
                             <option value="3">Premium  (₹1499.00)</option>
                             </select>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="pending">Pending</option>
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/Food_Delivery/public/admin.php?action=manage_restaurants" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Create Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
