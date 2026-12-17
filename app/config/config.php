<?php
// Start session for the whole project if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection settings
$host = "localhost";
$user = "root";             // change if different
$pass = "";       // change if you set a password
$db   = "food_delivery";    // database name

// Create connection using mysqli
$conn = new mysqli($host, $user, $pass, $db, 3306);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set character set to utf8 for proper encoding
$conn->set_charset("utf8");

// Base URL (optional, used for links in the project)
$base_url = "http://localhost/Food_Delivery/"; 


// Optional: you can define constants for reuse
define('BASE_URL', $base_url);
define('DB_CONN', $conn);
define('DB_HOST',$host);
define('DB_USER',$user);
define('DB_PASS',$pass);
define('DB_NAME',$db);

// Mail settings for password reset and order emails.
// Set MAIL_USERNAME / MAIL_PASSWORD as environment variables, or copy
// app/config/mail.example.php to app/config/mail.php (ignored by git).
$mailConfigFile = __DIR__ . '/mail.php';
$mailConfig = file_exists($mailConfigFile) ? require $mailConfigFile : [];
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: ($mailConfig['username'] ?? ''));
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: ($mailConfig['password'] ?? ''));
?>
