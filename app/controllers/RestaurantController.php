<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/Order.php';
use App\Models\Order;
class RestaurantController {
    private $restaurantModel;
    private $orderModel;

    public function __construct($conn) {
        $this->restaurantModel = new Restaurant($conn);
        $this->orderModel = new Order($conn);
    }

    // List all restaurants
    public function index() {
        $restaurants = $this->restaurantModel->getAllRestaurants();
        include __DIR__ . '/../views/restaurant/list.php';
    }

    // Show restaurant details with menu
    public function view($restaurant_id) {
        $restaurant = $this->restaurantModel->getRestaurantById($restaurant_id);
        $menu = $this->restaurantModel->getMenuByRestaurant($restaurant_id);
        include __DIR__ . '/../views/restaurant/view.php';
    }
 // List orders for logged-in restaurant
    public function myOrders() {
        if (!isset($_SESSION['restaurant_id'])) {
            $_SESSION['error'] = "Please log in first.";
            header("Location: /Food_Delivery/public/login.php");
            exit;
        }

        $restaurant_id = $_SESSION['restaurant_id'];
        $orders = $this->orderModel->getOrdersByRestaurant($restaurant_id);
        include __DIR__ . '/../views/restaurant/my_orders.php';
    }

    // Add a new restaurant
    public function add($data) {
        $user_id = $data['user_id'] ?? 0;
        $name = $data['name'] ?? '';
        $address = $data['address'] ?? '';
        $contact = $data['contact'] ?? '';
        $subscription_plan = $data['subscription_plan'] ?? '';
        $status = $data['status'] ?? 'pending';

        $result = $this->restaurantModel->addRestaurant($user_id, $name, $address, $contact, $subscription_plan, $status);

        if ($result === true) {
            $_SESSION['success'] = "Restaurant added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $result;
        }

        header("Location: /Food_Delivery/app/views/restaurant/list.php");
        exit;
    }

    // Update existing restaurant
    public function update($restaurant_id, $data) {
        $name = $data['name'] ?? '';
        $address = $data['address'] ?? '';
        $contact = $data['contact'] ?? '';
        $subscription_plan = $data['subscription_plan'] ?? '';
        $status = $data['status'] ?? 'pending';

        $result = $this->restaurantModel->updateRestaurant($restaurant_id, $name, $address, $contact, $subscription_plan, $status);

        if ($result === true) {
            $_SESSION['success'] = "Restaurant updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $result;
        }

        header("Location: /Food_Delivery/app/views/restaurant/list.php");
        exit;
    }

    // Delete restaurant
    public function delete($restaurant_id) {
        $result = $this->restaurantModel->deleteRestaurant($restaurant_id);

        if ($result === true) {
            $_SESSION['success'] = "Restaurant deleted successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $result;
        }

        header("Location: /Food_Delivery/app/views/restaurant/list.php");
        exit;
    }
}

// Example usage:

// $db is mysqli connection from config
$controller = new RestaurantController($conn);

// Example routing (basic)
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? 0;

switch ($action) {
    case 'view':
        $controller->view((int)$id);
        break;
    case 'my_orders':
        $controller->myOrders();
        break;
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->add($_POST);
        }
        break;
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update((int)$id, $_POST);
        }
        break;
    case 'delete':
        $controller->delete((int)$id);
        break;
    default:
        $controller->index();
        break;
}
