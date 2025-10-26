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
    <title>Create New User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4"><i class="fas fa-user-plus"></i> Create New User</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="/Food_Delivery/public/admin.php?action=create_new_user">
        <div class="mb-3">
            <label for="name" class="form-label"><i class="fas fa-user"></i> Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label"><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label"><i class="fas fa-phone"></i> Phone</label>
            <input type="tel" name="phone" id="phone"maxlength="10" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" >
        </div>

        <div class="mb-3">
            <label for="role" class="form-label"><i class="fas fa-user-cog"></i> Role</label>
            <select name="role" id="role" class="form-select">
                <option value="restaurant_owner" selected>Restaurant Owner</option>
                <option value="admin">Admin</option>
                <option value="customer">Customer</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Create User</button>
        <a href="/Food_Delivery/public/admin.php?action=manage_users" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
