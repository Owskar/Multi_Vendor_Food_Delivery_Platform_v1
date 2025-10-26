<?php
session_start(); // start session at the top

require_once __DIR__ . '/../vendor/autoload.php';

use App\Helpers\Database;
use App\Helpers\Auth;

$db = new Database();
$conn = $db->connect();
$auth = new Auth($conn);

$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = 'admin'; //trim($_POST['role']);

    $user = $auth->login($email, $password);

    if ($user !== false) {
        if ($user['role'] !== $role) {
            $error = "Invalid role selected for this account.";
        } else {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    ='admin';
            $_SESSION['name']    = $user['name'];

            // Redirect based on role
            switch ($role) {
                case 'admin':
                    header("Location:/Food_Delivery/public/admin.php");
                    break;
                case 'customer':
                    header("Location: /Food_Delivery/app/views/customer/home.php");
                    break;
                case 'restaurant_owner':
                    header("Location: /Food_Delivery/app/views/restaurant/dashboard.php");
                    break;
            }
            exit;
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Food Delivery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to right, #ff6b6b, #f06595);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            padding: 30px;
            animation: fadeIn 1s ease-in-out;
        }
        .login-card h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #ff6b6b;
        }
        .btn-primary {
            background: #ff6b6b;
            border: none;
        }
        .btn-primary:hover {
            background: #f06595;
        }
        .input-group-text {
            background: #ff6b6b;
            border: none;
            color: #fff;
        }
        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
                margin: 15px;
            }
        }
        @keyframes fadeIn {
            0% {opacity: 0; transform: translateY(-20px);}
            100% {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3>Login</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="">
        <!-- Role -->
        <!-- <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
            <select name="role" class="form-select" required>
                <option value="" disabled selected>Select role</option>
                <option value="admin">Admin</option>
                <option value="customer">Customer</option>
                <option value="restaurant_owner">Restaurant Owner</option>
            </select>
        </div> -->

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <!-- Password -->
        <div class="mb-3 input-group" id="password-field">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" id="password-input"
                   maxlength="16"
                   
                   title="8-16 chars, 1 uppercase, 1 lowercase, 1 number, 1 symbol" required> 
                   <!-- pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$" -->
            <span class="input-group-text" id="toggle-password" style="cursor: pointer;">
                <i class="fa-solid fa-eye" id="eye-icon"></i>
            </span>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
        <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a><br>
        <p class="text-center mt-3">Don’t have an account? <a href="signup.php" class="text-decoration-none">Sign up</a></p>
    </form>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password-input');
    const eyeIcon = document.getElementById('eye-icon');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });

    // Password validation border
    passwordInput.addEventListener('input', () => {
        // const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$/;
        // passwordInput.style.borderColor = regex.test(passwordInput.value) ? "green" : "red";
        // passwordInput.style.boxShadow = regex.test(passwordInput.value) ? "rgba(42, 221, 113, 0.75) 0px 7px 29px 0px" : "rgba(243, 31, 19, 0.75) 0px 7px 29px 0px";
    });
});
</script>

</body>
</html>
