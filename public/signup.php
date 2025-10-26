<?php
require_once __DIR__  . '/../app/controllers/CustomerController.php';

$controller = new CustomerController();
$message = '';

if(isset($_POST['signup'])) {
    $error = $controller->signup($_POST);
    if($error) $message = $error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Food Delivery</title>
   
   <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
     <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to right, #ff6b6b, #f06595);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .signup-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            padding: 30px;
            animation: fadeIn 1s ease-in-out;
        }
        .signup-card h3 {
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
            .signup-card {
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

<div class="signup-card">
    <h3>Create Account</h3>

    <?php if($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <!-- Name -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <!-- Password -->
        <!-- <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div> -->
          <!-- Password -->
<div class="mb-3 input-group" id="password-field">
    <span class="input-group-text"><i class="fas fa-lock"></i></span>
    <input type="password" name="password" class="form-control" placeholder="Password" id="password-input" maxlength="12" title="8-16 chars, 1 uppercase, 1 lowercase, 1 number, 1 symbol" required>
    <span class="input-group-text" id="toggle-password" style="cursor: pointer;">
       <i class="fa-solid fa-eye" id="eye-icon"></i>
    </span>
    <div id="password-message" style="font-size: 13px; color: red; margin-top: 5px;"></div>
</div>

        <!-- Phone -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-phone"></i></span>
            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" >
        </div>

        <button type="submit" name="signup" class="btn btn-primary w-100">Sign Up</button>
         <h6  class="text-center mt-2" style="font-size:11px;">By creating an account, I accept the Terms & Conditions & Privacy Policy</h6>
        <p class="text-center mt-3">Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></p>
    </form>
</div>

<!-- Bootstrap JS Bundle -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

<script>
const togglePassword = document.getElementById('toggle-password');
const passwordInput = document.getElementById('password-input');
const passwordMessage = document.getElementById('password-message');
const eyeIcon = document.getElementById('eye-icon');

togglePassword.addEventListener('click', function() {
    // Toggle input type
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    // Toggle icon correctly
    if (eyeIcon.classList.contains('fa-eye')) {
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
});


const passwordInput1 = document.getElementById('password-input');

passwordInput1.addEventListener('input', () => {
    const value = passwordInput1.value;
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,12}$/;
    passwordInput.style.boxShadow = regex.test(passwordInput.value) ? "" : "rgba(243, 31, 19, 0.75) 0px 3px 8px";
    passwordMessage.textContent = regex.test(passwordInput.value) ? " " : "8-16 chars, 1 uppercase, 1 lowercase, 1 number, 1 symbol";
    
});
</script>


</body>
</html>
