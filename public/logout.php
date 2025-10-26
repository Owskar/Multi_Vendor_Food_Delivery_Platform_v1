<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include Auth helper
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/Auth.php';
require_once __DIR__ . '/../app/helpers/Database.php';


use App\Helpers\Database;
use App\Helpers\Auth;

// DB connection (needed if Auth uses it)
$db = new Database();
$conn = $db->connect();
$auth = new Auth($conn);

// Logout the user
$auth->logout();

// Redirect to login page or index
header("Location: /Food_Delivery/public/index.php");
exit;
