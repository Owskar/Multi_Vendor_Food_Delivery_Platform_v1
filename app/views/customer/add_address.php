<?php
session_start();
include '../../config/config.php';

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address_line = $_POST['address_line'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip_code = $_POST['zip_code'];
    $latitude = $_POST['latitude'] ?: null;
    $longitude = $_POST['longitude'] ?: null;

    $stmt = $conn->prepare("INSERT INTO addresses (user_id, address_line, city, state, zip_code, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssdd", $user_id, $address_line, $city, $state, $zip_code, $latitude, $longitude);
    $stmt->execute();

    header("Location: profile.php?address_added=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Address - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; }
.card-hover:hover { transform: scale(1.02); transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
</head>
<body>

<div class="container mt-5">
<h2 class="text-center mb-4"><i class="fa fa-map-marker-alt me-2"></i>Add New Address</h2>

<div class="row justify-content-center">
<div class="col-lg-6">
    <div class="card card-hover shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fa fa-plus me-2"></i>New Address</h5>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Address Line</label>
                    <input type="text" name="address_line" class="form-control" placeholder="123 Main Street" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" placeholder="City" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" placeholder="State" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ZIP Code</label>
                    <input type="text" name="zip_code" class="form-control" placeholder="123456" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Latitude (optional)</label>
                    <input type="text" name="latitude" class="form-control" placeholder="e.g., 19.0760">
                </div>
                <div class="mb-3">
                    <label class="form-label">Longitude (optional)</label>
                    <input type="text" name="longitude" class="form-control" placeholder="e.g., 72.8777">
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="fa fa-save me-2"></i>Save Address</button>
            </form>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="profile.php" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i> Back to Profile</a>
    </div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
