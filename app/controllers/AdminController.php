<?php 
namespace App\Controllers;

require_once __DIR__ . '/../../vendor/autoload.php'; // Correct path to vendor

use App\Models\Restaurant;
use App\Models\User;
use App\Helpers\Database;

class AdminController {
    public $conn;
    public $restaurantModel;
    public $userModel;

    public function __construct() {
        if(session_status() === PHP_SESSION_NONE) session_start();

        $db = new Database();
        $this->conn = $db->connect();

          // Add this check
    if (!$this->conn) {
        die("DB connection failed");
    }
        $this->restaurantModel = new Restaurant($this->conn);
        $this->userModel = new User($this->conn);

        $this->requireAdmin();
    }

    // =====================
    // Check admin session
    // =====================
      private function requireAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: /Food_Delivery/public/index.php');
            exit;
        }
    }

    // =====================
    // Dashboard: summary counts
    // =====================
    public function dashboard() {
        $totalRestaurants = $this->restaurantModel->countRestaurants();
        $totalUsers = $this->userModel->countUsers();
        $totalOrders = $this->conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
        $totalRevenue = $this->conn->query("SELECT IFNULL(SUM(total_amount),0) AS revenue FROM orders")->fetch_assoc()['revenue'];
        $restaurants = $this->restaurantModel->getAllRestaurants();
        $users = $this->userModel->getAll();

        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // =====================
    // View all restaurants
    // =====================
    public function manageRestaurants() {
        $restaurants = $this->restaurantModel->getAllRestaurantsWithOwner();
        include __DIR__ . '/../views/admin/manage_restaurants.php';
    }

 // =====================
    // Create New restaurant
    // =====================
public function createRestaurant() {
    $error = '';
    $success = '';

    // Fetch owners
    $users = $this->userModel->getAllUsers();

    // Fetch subscription plans
    $subscriptionModel = new \App\Models\Subscription($this->conn);
    $plans = $subscriptionModel->getAllPlans();
     


    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = $_POST['user_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';
        $contact = $_POST['contact'] ?? '';
        $subscription_plan = $_POST['subscription_plan'] ?? '';
        $status = $_POST['status'] ?? 'pending';

        $result = $this->restaurantModel->addRestaurant(
            $user_id, $name, $address, $contact, $subscription_plan, $status
        );

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
            header('Location: /Food_Delivery/public/admin.php?action=create_restaurant.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }

    // Include the view (correct path)
    require_once __DIR__ . '/../views/admin/create_restaurant.php';
}


      // =====================
// Show create new user form & handle submission
// =====================
public function createUser() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $role = $_POST['role'] ?? 'restaurant_owner'; // default role

        $result = $this->userModel->addUser($name, $email, $password, $phone, $role);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
            header('Location: /Food_Delivery/public/admin.php?action=create_new_user');
            exit;
        } else {
            $error = $result['message'];
        }
    }

    // Load the create user form view
    include __DIR__ . '/../views/admin/create_new_user.php';
}
  //=====================
// Update user form & handle submission
// =====================
public function editUser($user_id)
{
    
    $userModel = new User($this->conn);

    $message = '';
    $user = $userModel->getUserById($user_id);

    if (!$user) {
        die("User not found");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $role = trim($_POST['role'] ?? '');

        if ($name && $email) {
            $updated = $userModel->updateUser($user_id, $name, $email,$phone,$role);
            if ($updated) {
                $message = "User updated successfully.";
                $user = $userModel->getUserById($user_id); // Refresh
            } else {
                $message = "Failed to update user.";
            }
        } else {
            $message = "All fields are required.";
        }
    }

    include __DIR__ . '/../views/admin/edit_user.php';
}
 //=====================
// Delete user 
// =====================

public function deleteUser($user_id)
{
   
    $userModel = new User($this->conn);
    $message = '';
    if (!$user_id) {
        die("User ID missing.");
    }
    $user = $userModel->getUserById($user_id);
    if (!$user) {
        die("User not found.");
    }

    // Handle confirmation via POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $confirm = $_POST['confirm'] ?? 'no';
        if ($confirm === 'yes') {
            if ($userModel->deleteUser($user_id)) {
                header("Location: admin.php?action=manage_users&deleted=1");
                exit;
            } else {
                $message = "Failed to delete user.";
            }
        } else {
            header("Location: admin.php?action=manage_users");
            exit;
        }
    }

    // Show confirmation view
    include __DIR__ . '/../views/admin/delete_user.php';
}


    // =====================
    // Approve / Suspend restaurant
    // =====================
    public function updateRestaurantStatus($restaurant_id, $status) {
        if (!in_array($status, ['pending','active','suspended'])) return false;
        return $this->restaurantModel->updateStatus($restaurant_id, $status);
    }

    // =====================
    // Delete restaurant
    // =====================
    public function deleteRestaurant($restaurant_id) {
        return $this->restaurantModel->deleteRestaurant($restaurant_id);
    }

    // =====================
    // View all users
    // =====================
    public function manageUsers() {
        $users = $this->userModel->getAllUsers();
        include __DIR__ . '/../views/admin/manage_users.php';
    }

    // =====================
    // Block / Unblock user
    // =====================
    public function updateUserStatus($user_id, $status) {
        if (!in_array($status, ['active','blocked'])) return false;
        return $this->userModel->updateStatus($user_id, $status);
    }
}
