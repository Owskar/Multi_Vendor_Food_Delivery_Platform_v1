<?php 
session_start();
include '../../config/config.php';

// Initialize cart session
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if(isset($_GET['add_to_cart'])){
    $item_id = $_GET['add_to_cart'];

    $stmt = $conn->prepare("
        SELECT mi.item_id, mi.name, mi.price, mi.image_url, mi.restaurant_id, mi.rating, r.name AS restaurant_name 
        FROM menu_items mi
        JOIN restaurants r ON mi.restaurant_id = r.restaurant_id
        WHERE mi.item_id=?
    ");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result_single = $stmt->get_result();

    if($result_single->num_rows > 0){
        $item = $result_single->fetch_assoc();

        if(isset($_SESSION['cart'][$item_id])){
            $_SESSION['cart'][$item_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$item_id] = [
                'item_id' => $item['item_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'image' => $item['image_url'],
                'quantity' => 1,
                'restaurant_id' => $item['restaurant_id'],
                'restaurant_name' => $item['restaurant_name'] ?? '',
                'rating' => $item['rating']
            ];
        }

        header("Location: home.php?added=1");
        exit();
    }
}

// Count items in cart
$cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

// Fetch categories
$category_result = $conn->query("SELECT category_id, name FROM categories ORDER BY name ASC");

// Pagination setup
$items_per_page = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Category filter
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

if($category_id > 0){
    $stmt = $conn->prepare("
        SELECT mi.*, r.name AS restaurant_name
        FROM menu_items mi
        JOIN restaurants r ON mi.restaurant_id = r.restaurant_id
        WHERE mi.category=?
        ORDER BY mi.is_veg DESC, mi.name ASC
        LIMIT ?,?
    ");
    $stmt->bind_param("iii", $category_id, $offset, $items_per_page);

    $count_stmt = $conn->prepare("SELECT COUNT(*) FROM menu_items WHERE category=?");
    $count_stmt->bind_param("i", $category_id);
    $count_stmt->execute();
    $count_stmt->bind_result($total_items);
    $count_stmt->fetch();
    $count_stmt->close();
} else {
    $stmt = $conn->prepare("
        SELECT mi.*, r.name AS restaurant_name
        FROM menu_items mi
        JOIN restaurants r ON mi.restaurant_id = r.restaurant_id
        ORDER BY mi.is_veg DESC, mi.name ASC
        LIMIT ?,?
    ");
    $stmt->bind_param("ii", $offset, $items_per_page);

    $result_total = $conn->query("SELECT COUNT(*) as total FROM menu_items");
    $total_items = $result_total->fetch_assoc()['total'];
}

$stmt->execute();
$menu_items = $stmt->get_result();

// Total pages
$total_pages = ceil($total_items / $items_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Home - Food Delivery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
body {
    background-color: #f5f5f5;
    font-family: 'Montserrat', sans-serif;
}

/* Navbar */
.navbar-brand { font-weight: 700; font-size: 1.5rem; }
.navbar-nav .nav-link { font-weight: 500; }

/* Category dropdown */
.dropdown-menu a { font-weight: 500; }

/* Cards */
.card-hover {
    transition: transform 0.3s, box-shadow 0.3s;
    border-radius: 10px;
    overflow: hidden;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Menu image */
.img-uniform {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px 8px 0 0;
    transition: transform 0.3s;
}
.card-hover:hover .img-uniform {
    transform: scale(1.05);
}

/* Add to cart button */
.btn-add-cart {
    background: linear-gradient(135deg, #0d6efd, #3b82f6);
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    transition: 0.3s;
}
.btn-add-cart:hover { background: linear-gradient(135deg, #084298, #0b5ed7); }

/* Price badge */
.price-badge {
    background: #198754;
    color: #fff;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
}

/* Star rating */
.star-rating i { margin: 0 2px; }

/* Pagination */
.pagination a {
    margin: 0 3px;
    border-radius: 50%;
}
.pagination .page-item.active .page-link {
    background: #0d6efd;
    border-color: #0d6efd;
}

/* Veg/Non-Veg indicator */
.veg-indicator, .nonveg-indicator {
    width: 22px;
    height: 22px;
    border-radius: 4px;
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.veg-indicator div, .nonveg-indicator div {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}
.veg-indicator { border: 2px solid green; background-color: white; }
.veg-indicator div { background-color: green; }
.nonveg-indicator { border: 2px solid red; background-color: white; }
.nonveg-indicator div { background-color: red; }

/* Responsive */
@media (max-width: 767px) { .img-uniform { height: 150px; } }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/app/views/customer/home.php"><i class="fa-solid fa-bowl-food me-2"></i> Food Delivery</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link ms-3" href="/Food_Delivery/app/views/customer/my_orders.php">My Orders</a></li>

        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="home.php"><strong>Show All</strong></a></li>
            <li><hr class="dropdown-divider"></li>
            <?php while($cat = $category_result->fetch_assoc()): ?>
              <li><a class="dropdown-item" href="home.php?category=<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['name']); ?></a></li>
            <?php endwhile; ?>
          </ul>
        </li>

        <li class="nav-item ms-lg-3">
          <a href="cart.php" class="btn btn-warning position-relative">
            <i class="fa fa-shopping-cart"></i> Cart
            <?php if($cart_count > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cart_count ?></span><?php endif; ?>
          </a>
        </li>

        <li class="nav-item ms-3">
          <a class="btn btn-danger nav-link" href="/Food_Delivery/public/index.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold">Available Menu Items</h2>
    <div class="row">
        <?php if($menu_items && $menu_items->num_rows > 0): ?>
            <?php while($row = $menu_items->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card card-hover h-100 position-relative">
                    <?php if(isset($row['is_veg']) && $row['is_veg'] == 1): ?>
                        <div class="veg-indicator" data-bs-toggle="tooltip" title="Vegetarian">
                            <div></div>
                        </div>
                    <?php else: ?>
                        <div class="nonveg-indicator" data-bs-toggle="tooltip" title="Non-Vegetarian">
                            <div></div>
                        </div>
                    <?php endif; ?>

                    <img src="<?= $base_url ?>public/assets/images/<?= $row['image_url'] ?>" class="card-img-top img-uniform" alt="<?= $row['name'] ?>" loading="lazy">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $row['name'] ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?= $row['restaurant_name'] ?></h6>
                        <p class="card-text price-badge">₹<?= $row['price'] ?></p>

                        <!-- Rating stars -->
                        <p class="star-rating mb-2">
                        <?php
                        $rating = isset($row['rating']) ? (float)$row['rating'] : 0;
                        for($i = 1; $i <= 5; $i++){
                            if($i <= floor($rating)){
                                echo "<i class='fa fa-star text-warning'></i>";
                            } elseif ($i - $rating < 1){
                                echo "<i class='fa fa-star-half-alt text-warning'></i>";
                            } else {
                                echo "<i class='fa fa-star text-secondary'></i>";
                            }
                        }
                        ?>
                        </p>

                        <a href="#" class="btn btn-add-cart w-100 mt-2" data-id="<?= $row['item_id'] ?>"><i class="fa fa-cart-plus me-1"></i> Add to Cart</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">No menu items found.</div>
        <?php endif; ?>
    </div>


    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php for($p=1;$p<=$total_pages;$p++): ?>
          <li class="page-item <?= $p==$page?'active':'' ?>">
            <a class="page-link" href="home.php?page=<?= $p ?><?= $category_id?'&category='.$category_id:'' ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-add-cart').forEach(btn => {
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const itemId = this.dataset.id;
      console.log('this is my item id', itemId);

      fetch('home.php?add_to_cart=' + itemId)
        .then(res => res.text())
        .then(() => {
          Swal.fire({
            title: 'Added to Cart!',
            icon: 'success',
            timer: 1500,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
          });
        });
    });
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>