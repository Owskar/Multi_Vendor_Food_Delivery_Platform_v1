<?php
// forgot_password.php
session_start();

require __DIR__ . '/../app/config/config.php';   // your DB config
require __DIR__ . '/../vendor/autoload.php';     // composer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!empty($email)) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            die("DB Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $user_id = $user['user_id'];

            $token = bin2hex(random_bytes(50));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $stmt2 = $conn->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE user_id=?");
            $stmt2->bind_param("ssi", $token, $expiry, $user_id);
            $stmt2->execute();

            $reset_link = "http://localhost/Food_Delivery/public/reset_password.php?token=" . urlencode($token);

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'ltest9420@gmail.com'; 
                $mail->Password = 'menezzlajzmcbcdq';   
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('ltest9420@gmail.com', 'Food Delivery Support');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $mail->Body    = "
                    <p>Hello,</p>
                    <p>We received a request to reset your password. Click below to reset it:</p>
                    <p><a href='$reset_link' style='display:inline-block; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Reset Password</a></p>
                    <p>If you didn’t request this, you can ignore this email.</p>
                ";

                $mail->send();
                $message = "<div class='alert alert-success'>Password reset link sent to your email.</div>";

            } catch (Exception $e) {
                $message = "<div class='alert alert-danger'>Mailer Error: {$mail->ErrorInfo}</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Email not found in our records.</div>";
        }

        $stmt->close();
        $conn->close();
    } else {
        $message = "<div class='alert alert-warning'>Please enter your email.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 1.5rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .btn-custom {
      background-color: #2575fc;
      border: none;
      border-radius: 30px;
      padding: 10px 20px;
    }
    .btn-custom:hover {
      background-color: #1b5ed8;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4">
          <div class="card-body text-center">
            <h3 class="mb-4"><i class="fa-solid fa-key text-primary"></i> Forgot Password</h3>

            <?= $message ?>

            <form method="POST">
              <div class="mb-3 text-start">
                <label for="email" class="form-label">Enter your email</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                  <input type="email" name="email" id="email" class="form-control" placeholder="your@email.com" required>
                </div>
              </div>
              <button type="submit" class="btn btn-custom w-100">Send Reset Link</button>
            </form>

            <div class="mt-3">
              <a href="login.php" class="text-decoration-none">Back to Login</a> |
              <a href="signup.php" class="text-decoration-none">Sign Up</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
