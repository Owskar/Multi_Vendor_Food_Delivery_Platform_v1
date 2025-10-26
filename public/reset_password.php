<?php
session_start();

require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../vendor/autoload.php'; // Make sure PHPMailer is loaded

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

//  Validate token
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3>Invalid or missing token.</h3>
            <a href='forgot_password.php'>Go Back</a>
         </div>");
}

$token = $_GET['token'];

//  Connect to DB
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

//  Check token validity
$stmt = $conn->prepare("SELECT user_id, email, token_expiry, name FROM users WHERE reset_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3>Invalid or expired token.</h3>
            <a href='forgot_password.php'>Request New Link</a>
         </div>");
}

$user = $result->fetch_assoc();
$user_id = $user['user_id'];
$email = $user['email'];
$username = $user['name'] ?? 'User'; // fetch name directly from same query
$expiry = strtotime($user['token_expiry']);

//  Check expiry
if (time() > $expiry) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3>Your reset link has expired.</h3>
            <a href='forgot_password.php'>Request New Link</a>
         </div>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if (empty($new_pass) || empty($confirm_pass)) {
        $message = "<div class='alert alert-warning'>Please fill in all fields.</div>";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    } elseif (strlen($new_pass) < 6) {
        $message = "<div class='alert alert-warning'>Password must be at least 6 characters.</div>";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_BCRYPT);

        $stmt2 = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, token_expiry=NULL WHERE user_id=?");
        $stmt2->bind_param("si", $hashed, $user_id);
        $stmt2->execute();
        
        if ($stmt2->affected_rows > 0) {

            // Send confirmation email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'ltest9420@gmail.com'; // your sender email
                $mail->Password = 'menezzlajzmcbcdq';   // app password 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('ltest9420@gmail.com', 'Food Delivery Support');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Your Password Has Been Reset';
                $mail->Body = "
                    <p>Hello <b>$username</b>,</p>
                    <p>This is a confirmation that your password was successfully reset.</p>
                    <p>If you did not make this change, please contact our support team immediately.</p>
                    <br>
                    <p>Regards,<br><b>Food Delivery Support Team</b></p>
                ";

                $mail->send();
            } catch (Exception $e) {
                error_log("Mailer Error: {$mail->ErrorInfo}");
                $message .= "<div class='alert alert-warning mt-2'>Password changed but email could not be sent.</div>";
            }

            $message = "<div class='alert alert-success'>Your password has been reset successfully. 
                        A confirmation email has been sent to your inbox. 
                        <a href='login.php' class='text-decoration-none fw-bold'>Login now</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
        }

        $stmt2->close();
    }
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 1.5rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      transition: transform 0.3s ease-in-out;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .btn-custom {
      background: linear-gradient(90deg, #2575fc, #6a11cb);
      border: none;
      border-radius: 30px;
      padding: 10px 20px;
      color: white;
      font-weight: 500;
      transition: all 0.3s;
    }
    .btn-custom:hover {
      background: linear-gradient(90deg, #1b5ed8, #581b98);
      transform: translateY(-2px);
    }
    .form-control:focus {
      box-shadow: 0 0 10px rgba(37,117,252,0.5);
      border-color: #2575fc;
    }
    .icon-box {
      font-size: 45px;
      color: #2575fc;
      margin-bottom: 10px;
    }
    .eye-icon {
      cursor: pointer;
      user-select: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4">
          <div class="card-body text-center">
            <div class="icon-box">
              <i class="fa-solid fa-lock"></i>
            </div>
            <h3 class="mb-3">Reset Your Password</h3>
            <?= $message ?>

            <form method="POST" novalidate>
              <div class="mb-3 text-start">
                <label for="password" class="form-label">New Password</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                  <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password" required>
                  <span class="input-group-text eye-icon" onclick="togglePassword('password', this)">
                    <i class="fa-solid fa-eye"></i>
                  </span>
                </div>
              </div>

              <div class="mb-3 text-start">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-check"></i></span>
                  <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
                  <span class="input-group-text eye-icon" onclick="togglePassword('confirm_password', this)">
                    <i class="fa-solid fa-eye"></i>
                  </span>
                </div>
              </div>

              <button type="submit" class="btn btn-custom w-100 mt-2">Update Password</button>
            </form>

            <div class="mt-3">
              <a href="login.php" class="text-decoration-none text-primary fw-semibold">Back to Login</a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    function togglePassword(id, iconElement) {
      const input = document.getElementById(id);
      const icon = iconElement.querySelector('i');
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }

    // Password match indicator
    const pass = document.getElementById('password');
    const confirmPass = document.getElementById('confirm_password');
    confirmPass.addEventListener('input', () => {
      if (confirmPass.value !== pass.value) {
        confirmPass.style.boxShadow = '0 0 8px red';
      } else {
        confirmPass.style.boxShadow = '0 0 8px limegreen';
      }
    });
  </script>
</body>
</html>
