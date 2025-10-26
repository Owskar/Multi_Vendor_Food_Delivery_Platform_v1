<?php
// Start session and load Auth
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/Database.php';
require_once __DIR__ . '/../app/helpers/Auth.php';

use App\Helpers\Database;
use App\Helpers\Auth;

// DB connection
$db = new Database();
$conn = $db->connect();
$auth = new Auth($conn);

// Redirect logged-in users based on role
// if ($auth->isLoggedIn()) {
//     $user = $auth->user();
//     switch ($user['role']) {
//         case 'customer':
//             header("Location: /Food_Delivery/app/views/customer/home.php");
//             exit;
//         case 'restaurant_owner':
//             header("Location: /Food_Delivery/app/restaurant/dashboard.php");
//             exit;
//         case 'admin':
//             header("Location: /Food_Delivery/app/views/admin/dashboard.php");
//             exit;
//     }
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Delivery Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
     <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>
     <!-- Google Fonts CDN -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .hero {
            background: url('assets/images/wide_selection.jpg') no-repeat center center;
            background-size: cover;
            height: 95vh;
            color: white;
            display: flex;
            align-items: center;
        }
        .hero-overlay {
            background: rgba(0,0,0,0.5);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-text {
            text-align: center;
        }



         body {
      background-color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .food-section {
      text-align: center;
      padding: 80px 20px;
      position: relative;
      overflow: hidden;
    }

    .food-section h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #e23744; /* Zomato red */
    }

    .food-section p {
      font-size: 1.1rem;
      color: #4f4f4f;
      margin-top: 15px;
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      70% { transform: translateY(-30px); }
      100% { transform: translateY(0px); }
    }


/* Make floating images more responsive */
.food-img {
  position: absolute;
  max-width: 20vw; /* responsive sizing */
  height: auto;
  animation: float 6s ease-in-out infinite;
  z-index: 1;
}

/* Adjust specific items */
.burger { top: 1%; left: 5%;max-width: 12vw; }
.pizza { bottom: 20%; right: 5%;max-width: 12vw; }
.salad { bottom: 55%; right: 20%;max-width: 12vw; }
.latte { top: 75%; left: -1%;max-width: 7vw; }
.tomato { top: 88%; left: 2%; width: 10vw; max-width: 60px; }
.tacos{bottom: 20%; right: 15%;max-width: 12vw;}
/*Ultra-wide desktops (≥1440px) adjustments*/ 

@media (max-width: 1440px) {
  .food-img {
    max-width: 13vw; /* shrink images */
  }

  .burger { top: 15%; left: 15%; max-width: 9vw; }
  .pizza { bottom: 21%; right: 6%; width: 9vw;}
  .salad { bottom: 53%; right: 15%; }
  .latte { top: 63%;left: 6%;width: 7vw; }
  .tomato { display: none; } /* hide tomato on small screens */
}


/*Tablets & small laptop (769px–1024px) adjustments */
@media (max-width: 1024px) {
  .food-img {
    max-width: 12vw; /* shrink images */
  }

  .burger { top: 7%; left:12%;max-width: 15vw; }
  .pizza { bottom: 21%; right: 3%; width: 9vw;}
  .salad { bottom: 60%; right: 10%;max-width: 15vw; }
  .latte { top: 66%;left: 32%;width: 8vw; }
  .tomato { display: none; } /* hide tomato on small screens */
}
/* Mobile (481px–768px) adjustments */
@media (max-width: 768px) {
  .food-img {
    max-width: 12vw; /* shrink images */
  }

  .burger { top: 15%; left: 16%;max-width: 15vw; }
  .pizza { bottom: 21%; right: 3%; width: 9vw;}
  .salad { bottom: 65%; right: 10%; max-width: 20vw;}
  .latte { top: 62%;left: 32%;width: 12vw; }
  .tomato { display: none; } /* hide tomato on small screens */
}

/*Extra small (≤480px) phones */
@media (max-width: 480px) {
  .food-img {
    max-width: 15vw;
  }

  .burger { display: none;}
  .pizza { bottom: 36%; right: 10%;width: 20vw; }
  .salad { display: none; } /* hide salad on very small screens */
  .latte { top: 75%; left: 14%; width: 22vw; }
}

    /* Stats box */
    .stats-box {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.08);
      padding: 30px;
      margin-top: 40px;
    }

    .stat h2 {
      font-size: 1.8rem;
      font-weight: 700;
      color: #333;
    }

    .stat p {
      margin: 0;
      font-size: 1rem;
      color: #555;
    }
    </style>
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
                <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="signup.php" class="nav-link">Sign Up</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay">
        <div class="hero-text">
            <h1 class="display-4">Delicious Food Delivered To You</h1>
            <p class="lead">Order from your favorite restaurants easily</p>
            <?php if (isset($_SESSION['user_id'])): ?>
    <!-- If logged in, go to customer home -->
    <a href="/Food_Delivery/app/views/customer/home.php" class="btn btn-primary btn-lg">Get Started</a>
  <?php else: ?>
    <!-- If not logged in, go to signup/login -->
    <a href="signup.php" class="btn btn-primary btn-lg">Get Started</a>
  <?php endif; ?>
            <!-- <a href="/Food_Delivery/app/views/customer/home.php" class="btn btn-primary btn-lg w-50 w-md-auto">Get Started</a> -->
        </div>
    </div>
</section>
<section class="food-section">
    <!-- Floating images -->
    <img src="assets/images/burger.png" alt="Burger" class="food-img burger">
    <img src="assets/images/pizza.png" alt="Pizza" class="food-img pizza">
    <img src="assets/images/latte.png" alt="Latte" class="food-img latte">
     <!-- <img src="assets/images/tacoss.png" alt="Tacos" class="food-img tacos"> -->
    <!-- <img src="assets/images/tomato.png" alt="Tomato" class="food-img tomato"> -->
    <img src="assets/images/salad.png" alt="Salad" class="food-img salad">

    <!-- Text -->
    <h1>Better food for<br>more people</h1>
    <p>For over a decade, we’ve enabled our customers to discover new tastes,<br>
       delivered right to their doorstep.</p>

    <!-- Stats -->
    <div class="container stats-box">
      <div class="row text-center">
        <div class="col-md-4 stat">
          <h2>3,00,000+</h2>
          <p>restaurants</p>
        </div>
        <div class="col-md-4 stat">
          <h2>800+</h2>
          <p>cities</p>
        </div>
        <div class="col-md-4 stat">
          <h2>3 billion+</h2>
          <p>orders delivered</p>
        </div>
      </div>
    </div>
  </section>
<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                     <img src="assets/images/wide_selection1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Wide Selection</h5>
                        <p class="card-text">Choose from a variety of restaurants and cuisines.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="assets/images/food-hero1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Fast Delivery</h5>
                        <p class="card-text">Get your food delivered quickly and fresh.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                     <img src="assets/images/easy_payments.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Easy Payments</h5>
                        <p class="card-text">Pay easily with multiple payment options.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Food Delivery Platform. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
