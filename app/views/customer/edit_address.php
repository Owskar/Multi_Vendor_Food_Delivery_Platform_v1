<?php
session_start();
include '../../config/config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Get address ID
$address_id = $_GET['id'] ?? null;
if (!$address_id) {
    header("Location: /Food_Delivery/app/views/customer/profile.php");
    exit();
}

// Fetch address
$stmt = $conn->prepare("SELECT * FROM addresses WHERE address_id=? AND user_id=?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$address = $result->fetch_assoc();
if (!$address) {
    header("Location: /Food_Delivery/app/views/customer/profile.php");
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

    $stmt_update = $conn->prepare("UPDATE addresses SET address_line=?, city=?, state=?, zip_code=?, latitude=?, longitude=? WHERE address_id=? AND user_id=?");
    $stmt_update->bind_param("sssssddi", $address_line, $city, $state, $zip_code, $latitude, $longitude, $address_id, $user_id);
    $stmt_update->execute();

    header("Location: profile.php?address_updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Address - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>body {background:#f8f9fa; font-family:'Montserrat',sans-serif;} .card-hover:hover{transform:scale(1.02);transition:.3s;box-shadow:0 5px 15px rgba(0,0,0,.2);}</style>
</head>
<body>

<div class="container mt-5">
<h2 class="text-center mb-4"><i class="fa fa-edit me-2"></i>Edit Address</h2>
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card card-hover shadow-sm">
<div class="card-header bg-warning text-white">
<h5 class="mb-0"><i class="fa fa-map-marker-alt me-2"></i>Address Details</h5>
</div>
<div class="card-body">
<form method="post">
    <div class="mb-3"><label class="form-label">Address Line</label>
    <input type="text" name="address_line" class="form-control" value="<?= htmlspecialchars($address['address_line']) ?>" required></div>
    <div class="mb-3"><label class="form-label">City</label>
    <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($address['city']) ?>" required></div>
    <div class="mb-3"><label class="form-label">State</label>
    <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($address['state']) ?>" required></div>
    <div class="mb-3"><label class="form-label">ZIP Code</label>
    <input type="text" name="zip_code" class="form-control" value="<?= htmlspecialchars($address['zip_code']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Latitude (optional)</label>
    <input type="text" name="latitude" class="form-control" value="<?= htmlspecialchars($address['latitude']) ?>"></div>
    <div class="mb-3"><label class="form-label">Longitude (optional)</label>
    <input type="text" name="longitude" class="form-control" value="<?= htmlspecialchars($address['longitude']) ?>"></div>
    <button type="submit" class="btn btn-warning w-100"><i class="fa fa-save me-2"></i>Update Address</button>
</form>
</div>
</div>
<div class="text-center mt-3">
<a href="/Food_Delivery/app/views/customer/profile.php" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i>Back to Profile</a>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
