<?php
session_start();
include '../../config/config.php';

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item from cart
if(isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Calculate totals
$cart_count = 0;
$total = 0;
foreach($_SESSION['cart'] as $item){
    if(is_array($item) && isset($item['quantity'], $item['price'])){
        $cart_count += $item['quantity'];
        $total += $item['quantity'] * $item['price'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Your Cart - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {background-color:#f8f9fa;font-family:'Poppins', sans-serif;}
.navbar-brand i {color:#ffdd57;}
.cart-card {border:none;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.08);transition: transform 0.2s ease, box-shadow 0.2s ease;}
.cart-card:hover {transform:scale(1.01);box-shadow:0 6px 15px rgba(0,0,0,0.15);}
.cart-header {background-color:#0d6efd;color:white;border-radius:15px 15px 0 0;padding:12px 20px;}
.cart-item {border-bottom:1px solid #eee;padding:10px 0;}
.img-cart {width:100%;height:250px;object-fit:cover;border-radius:8px;}
.sticky-checkout {position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid #ddd;padding:10px;z-index:999;display:none;box-shadow:0 -2px 6px rgba(0,0,0,0.1);}
@media(max-width:767px) {
    .sticky-checkout {display:flex;justify-content:space-between;align-items:center;}
    .desktop-checkout {display:none;}
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/Food_Delivery/app/views/customer/home.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="btn btn-success nav-link ms-3" href="/Food_Delivery/app/views/customer/home.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li class="nav-item"><a class="btn btn-danger nav-link ms-3" href="/Food_Delivery/public/index.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
<h2 class="text-center mb-4"><i class="fa-solid fa-cart-shopping me-2"></i>Your Cart (<?= $cart_count ?> items)</h2>

<?php if(empty($_SESSION['cart'])): ?>
    <div class="text-center mt-5">
        <i class="fa-solid fa-basket-shopping fa-3x text-muted mb-3"></i>
        <h5>Your cart is empty.</h5>
        <a href="home.php" class="btn btn-primary mt-3"><i class="fa-solid fa-arrow-left me-1"></i> Shop Now</a>
    </div>
<?php else: ?>
<div class="row g-4">
    <?php foreach($_SESSION['cart'] as $id => $item): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card cart-card">
                <div class="cart-header">
                    <h5 class="mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                </div>
                <div class="card-body">
                    <img src="<?= $base_url ?>public/assets/images/<?= $item['image'] ?>" class="img-cart mb-3" alt="<?= $item['name'] ?>">
                    <p><i class="fa-solid fa-tag me-2 text-primary"></i>Price: ₹<?= number_format($item['price'],2) ?></p>
                    <p><i class="fa-solid fa-sort-numeric-up me-2 text-success"></i>Quantity: 
                        <input type="number" class="form-control quantity-input" value="<?= $item['quantity'] ?>" min="1" style="width:70px;display:inline-block;">
                    </p>
                    <p><i class="fa-solid fa-coins me-2 text-warning"></i>Subtotal: ₹<span class="item-subtotal"><?= number_format($item['price']*$item['quantity'],2) ?></span></p>
                    <a href="cart.php?remove=<?= $id ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash me-1"></i>Remove</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 desktop-checkout">
    <a href="home.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Continue Shopping</a>
    <h4>Total: ₹<span id="cart-total"><?= number_format($total,2) ?></span></h4>
    <a href="/Food_Delivery/public/checkout.php" class="btn btn-success btn-lg"><i class="fa-solid fa-cart-shopping"></i> Checkout</a>
</div>

<div class="sticky-checkout">
    <div><strong>Total: ₹<span id="sticky-total"><?= number_format($total,2) ?></span></strong></div>
    <a href="/Food_Delivery/public/checkout.php" class="btn btn-success btn-sm"><i class="fa-solid fa-cart-shopping"></i> Checkout</a>
</div>

<?php endif; ?>
</div>

<script>
// Update subtotal and total dynamically
const quantityInputs = document.querySelectorAll('.quantity-input');
const cartTotalEl = document.getElementById('cart-total');
const stickyTotalEl = document.getElementById('sticky-total');

quantityInputs.forEach(input => {
    input.addEventListener('input', () => {
        const row = input.closest('.card-body');
        const price = parseFloat(row.querySelector('p:nth-child(2)').textContent.replace(/[^0-9.]/g,""));
        const quantity = parseInt(input.value);
        const subtotalEl = row.querySelector('.item-subtotal');
        subtotalEl.textContent = (price * quantity).toFixed(2);

        let total = 0;
        document.querySelectorAll('.item-subtotal').forEach(el => {
            total += parseFloat(el.textContent);
        });

        cartTotalEl.textContent = total.toFixed(2);
        stickyTotalEl.textContent = total.toFixed(2);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
