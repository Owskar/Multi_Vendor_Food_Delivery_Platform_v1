<?php
// Start session and load Auth
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/Database.php';
require_once __DIR__ . '/../../helpers/Auth.php';

use App\Helpers\Database;
use App\Helpers\Auth;

// DB connection
$db = new Database();
$conn = $db->connect();
$auth = new Auth($conn);

// Restrict access to restaurant_owner only
$auth->requireRole('restaurant_owner');

// Get current user info
$user = $auth->user();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restaurant Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
    }

    /* Cards styling */
    .card-dashboard {
        border-radius: 15px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-align: center;
    }
    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .card-dashboard .icon {
        font-size: 3rem;
        color: white;
        padding: 20px;
        border-radius: 50%;
        margin-bottom: 15px;
    }

    .card-menu {
        background: linear-gradient(135deg, #0d6efd, #3b82f6);
    }
    .card-orders {
        background: linear-gradient(135deg, #f59e0b, #facc15);
    }
    .card-support {
        background: linear-gradient(135deg, #6c757d, #adb5bd);
    }

    .card-dashboard h5 {
        color: white;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .card-dashboard p {
        color: #f1f1f1;
        font-size: 0.95rem;
    }

    .btn-dashboard {
        background-color: white;
        color: #000;
        font-weight: 600;
        border-radius: 50px;
        padding: 8px 20px;
        text-transform: uppercase;
        transition: 0.3s;
    }
    .btn-dashboard:hover {
        background-color: rgba(255,255,255,0.8);
        color: #000;
    }

    .dashboard-footer {
        margin-top: 50px;
        text-align: center;
        font-size: 0.9rem;
        color: #6c757d;
    }

    @media (max-width: 575.98px) {
        .card-dashboard .icon {
            font-size: 2rem;
            padding: 15px;
        }
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">Food Delivery</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <span class="nav-link text-white fw-semibold">Welcome, <?= htmlspecialchars($user['name']); ?></span>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger nav-link px-4" href="/Food_Delivery/public/index.php">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold">Restaurant Owner Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-dashboard card-menu p-4 shadow-sm">
                <div class="icon bg-white bg-opacity-25 mx-auto">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <h5>Manage Menu</h5>
                <p>Add, update, or delete food items to keep your menu fresh and attractive.</p>
                <a href="/Food_Delivery/app/views/restaurant/manage_menu.php" class="btn btn-dashboard mt-2">Go to Menu</a>
                 <!-- <a href="/Food_Delivery/app/views/restaurant/manageMenu.php" class="btn btn-success mt-2">Old Menu Button</a> -->

            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-dashboard card-orders p-4 shadow-sm">
                <div class="icon bg-white bg-opacity-25 mx-auto">
                    <i class="fa-solid fa-basket-shopping"></i>
                </div>
                <h5>View Orders</h5>
                <p>Monitor and manage customer orders efficiently to ensure timely delivery.</p>
                <a href="/Food_Delivery/app/views/restaurant/order_details.php" class="btn btn-dashboard mt-2">Go to Orders</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-dashboard card-support p-4 shadow-sm">
                <div class="icon bg-white bg-opacity-25 mx-auto">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h5>Customer Support</h5>
                <p>Provide assistance to customers and resolve issues promptly.</p>
                <a href="/Food_Delivery/app/views/restaurant/support.php" class="btn btn-dashboard mt-2">Contact Support</a>
            </div>
        </div>
    </div>

    <div class="dashboard-footer mt-5">
        Logged in as: <strong><?= htmlspecialchars($user['role']); ?></strong>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
