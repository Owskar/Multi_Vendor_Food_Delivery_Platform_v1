<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
// Import the namespaced User class
use App\Models\User;

class CustomerController {
    private $userModel;

    public function __construct() {
        global $conn; // Use the mysqli connection from config.php
        $this->userModel = new User($conn);
    }

    /**
     * Handle customer signup
     */
    public function signup($data) {
        $name = trim($data['name']);
        $email = trim($data['email']);
        $password = $data['password'];
        $phone = trim($data['phone']);

        $result = $this->userModel->register($name, $email, $password, $phone, 'customer');

        if($result['success']) {
            $_SESSION['success'] = $result['message'];
            header("Location: /Food_Delivery/public/login.php");
            exit;
        } else {
            return $result['message'];
        }
    }

    /**
     * Handle customer login
     */
    public function login($data) {
        $email = trim($data['email']);
        $password = $data['password'];

        $user = $this->userModel->login($email, $password);

        if($user && $user['role'] === 'customer') {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect to customer dashboard or homepage
            header("Location: /Food_Delivery/public/index.php");
            exit;
        } else {
            return "Invalid email or password!";
        }
    }

    /**
     * Logout customer
     */
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: /Food_Delivery/public/login.php");
        exit;
    }

    /**
     * Get all customers
     */
    public function getAllCustomers() {
        return $this->userModel->getAll();
    }
}
?>
