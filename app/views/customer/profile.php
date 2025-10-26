<?php
session_start();
include '../../config/config.php';

// Get logged-in user ID from session
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch user details
$stmt_user = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
$user = $user_result->fetch_assoc();

// Fetch user addresses
$stmt_addr = $conn->prepare("SELECT * FROM addresses WHERE user_id=? ORDER BY address_id DESC");
$stmt_addr->bind_param("i", $user_id);
$stmt_addr->execute();
$addresses_result = $stmt_addr->get_result();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $stmt_update = $conn->prepare("UPDATE users SET name=?, phone=? WHERE user_id=?");
    $stmt_update->bind_param("ssi", $name, $phone, $user_id);
    $stmt_update->execute();
    header("Location: profile.php?updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; }
.card-hover:hover { transform: scale(1.02); transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/app/views/customer/home.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-success nav-link ms-3" href="/Food_Delivery/app/views/customer/home.php">Go To Home</a></li>
         <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php">Logout</a></li>

      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5 mb-5">
<h2 class="text-center mb-4"><i class="fa fa-user me-2"></i>My Profile</h2>

<?php if(isset($_GET['updated'])): ?>
<div class="alert alert-success text-center">Profile updated successfully!</div>
<?php endif; ?>

<div class="row">

    <!-- Profile Info -->
    <div class="col-lg-6 mb-4">
        <div class="card card-hover shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fa fa-user-circle me-2"></i>Profile Details</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (read-only)</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control" maxlength="10" value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['role']) ?>" disabled>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary w-100"><i class="fa fa-save me-2"></i>Update Profile</button>
                </form>
                 <button  class="btn btn-primary mt-3 w-100"><a href="/Food_Delivery/public/checkout.php" style="text-decoration:none;color:white;"><i class="fa-solid fa-money-check-dollar"></i> Go To Checkout</a></button>
            </div>
        </div>
    </div>

    <!-- Addresses -->
    <div class="col-lg-6 mb-4">
        <div class="card card-hover shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fa fa-map-marker-alt me-2"></i>Saved Addresses
                    <a href="add_address.php" class="btn btn-light btn-sm float-end"><i class="fa fa-plus"></i> Add Address</a>
                </h5>
            </div>
            <div class="card-body">
                <?php if($addresses_result->num_rows > 0): ?>
                    <?php while($addr = $addresses_result->fetch_assoc()): ?>
                    <div class="border p-3 mb-3 rounded shadow-sm">
                        <p class="mb-1"><strong><?= htmlspecialchars($addr['address_line']) ?></strong></p>
                        <p class="mb-1"><?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> - <?= htmlspecialchars($addr['zip_code']) ?></p>
                        <div>
                            <a href="edit_address.php?id=<?= $addr['address_id'] ?>" class="btn btn-sm btn-warning me-2"><i class="fa fa-edit"></i> Edit</a>
                            <a href="delete_address.php?id=<?= $addr['address_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this address?');"><i class="fa fa-trash"></i> Delete</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted">No saved addresses. Click "Add Address" to save your delivery locations.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
