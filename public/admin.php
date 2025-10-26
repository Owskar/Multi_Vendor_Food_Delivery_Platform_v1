<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Controllers\AdminController;

// Start session (if not already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create admin controller
$admin = new AdminController();

// Check if a specific action is requested
$action = $_GET['action'] ?? 'dashboard';

switch ($action) {
    case 'create_restaurant':
        // call a method to show create restaurant form
        $admin->createRestaurant(); // you need to implement this in AdminController
        break;
    
    case 'manage_restaurants':
        $admin->manageRestaurants();
        break;

    case 'create_new_user':
        $admin->createUser();
        break;
      case 'editUser':
    $user_id = $_GET['id'] ?? null;
    if ($user_id) {
        $admin->editUser($user_id);
    } else {
        echo "User ID missing.";
    }
    break;
    
    case 'deleteUser':
    $user_id = $_GET['id'] ?? null;
    if ($user_id) {
        $admin->deleteUser($user_id);
    } else {
        echo "User ID missing.";
    }
    break;

    default:
        // Default action: show dashboard
        $admin->dashboard();
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
     <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>
     <!-- Google Fonts CDN -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#" style="color: white;font-weight: 700;font-family: 'Montserrat', sans-serif;"><i class="fa-solid fa-bowl-food"></i> Food Delivery</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#" class="nav-link">Hello Admin</a></li>
        <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php">Logout</a></li>
                <li class="nav-item"><a href="signup.php" class="btn btn-success nav-link">Sign Up</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>