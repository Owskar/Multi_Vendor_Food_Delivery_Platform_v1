<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/MenuItem.php';
use App\Models\MenuItem;

class MenuController {
    private $menuModel;
    private $imagesDir;
    private $imageUrlBase;

    public function __construct($conn) {
        $this->menuModel = new MenuItem($conn);

        // File paths for images
        $this->imagesDir = __DIR__ . '/../../public/assets/images/';
        $this->imageUrlBase = '/Food_Delivery/public/assets/images/';

        if (!is_dir($this->imagesDir)) {
            mkdir($this->imagesDir, 0755, true);
        }
    }

    // List all menu items for logged-in restaurant
    public function index() {
        if (!isset($_SESSION['restaurant_id'])) {
            $_SESSION['error'] = "Please log in first.";
            header("Location: /Food_Delivery/public/login.php");
            exit;
        }
        $restaurant_id = $_SESSION['restaurant_id'];
        $menu_items = $this->menuModel->getAllByRestaurant($restaurant_id);
        $categories = $this->menuModel->getCategories();
        include __DIR__ . '/../views/restaurant/manage_menu.php';
    }

    // Add a new menu item
    public function add($data, $files) {
        $restaurant_id = $_SESSION['restaurant_id'] ?? 0;
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = (float)($data['price'] ?? 0);
        $category = (int)($data['category'] ?? 0);
        $rating = (float)($data['rating'] ?? 0);
        $is_veg = isset($data['is_veg']) ? 1 : 0;
        $image_url = '';

        // Handle image upload
        if (!empty($files['image_file']) && $files['image_file']['error'] === UPLOAD_ERR_OK) {
            $image_url = $this->uploadImage($files['image_file']);
        }

        $result = $this->menuModel->addItem($restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg);

        $_SESSION['success'] = $result === true ? "Item added successfully." : "Error: " . $result;
        header("Location: manage_menu.php");
        exit;
    }

    // Update menu item
    public function update($data, $files) {
        $restaurant_id = $_SESSION['restaurant_id'] ?? 0;
        $item_id = (int)($data['item_id'] ?? 0);
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = (float)($data['price'] ?? 0);
        $category = (int)($data['category'] ?? 0);
        $rating = (float)($data['rating'] ?? 0);
        $is_veg = isset($data['is_veg']) ? 1 : 0;

        $current = $this->menuModel->getItem($item_id, $restaurant_id);
        $image_url = $current['image_url'] ?? '';

        // Handle new image
        if (!empty($files['image_file']) && $files['image_file']['error'] === UPLOAD_ERR_OK) {
            $newImage = $this->uploadImage($files['image_file']);
            if ($newImage) {
                if ($image_url && file_exists($this->imagesDir . $image_url)) unlink($this->imagesDir . $image_url);
                $image_url = $newImage;
            }
        }

        $result = $this->menuModel->updateItem($item_id, $restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg);

        $_SESSION['success'] = $result === true ? "Item updated successfully." : "Error: " . $result;
        header("Location: manage_menu.php");
        exit;
    }

    // Delete menu item
    public function delete($item_id) {
        $restaurant_id = $_SESSION['restaurant_id'] ?? 0;
        $current = $this->menuModel->getItem($item_id, $restaurant_id);

        if ($current && $current['image_url'] && file_exists($this->imagesDir . $current['image_url'])) {
            unlink($this->imagesDir . $current['image_url']);
        }

        $result = $this->menuModel->deleteItem($item_id, $restaurant_id);

        $_SESSION['success'] = $result === true ? "Item deleted successfully." : "Error: " . $result;
        header("Location: manage_menu.php");
        exit;
    }

    // Upload helper
    private function uploadImage($file) {
        $fileTmp = $file['tmp_name'];
        $fileName = $file['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($ext, $allowed)) return false;

        $newFile = uniqid('menu_', true) . '.' . $ext;
        $dest = $this->imagesDir . $newFile;
        return move_uploaded_file($fileTmp, $dest) ? $newFile : false;
    }
}

// Routing example
$controller = new MenuController($conn);
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $controller->add($_POST, $_FILES);
        break;
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $controller->update($_POST, $_FILES);
        break;
    case 'delete':
        $controller->delete((int)($_GET['id'] ?? 0));
        break;
    default:
        $controller->index();
        break;
}
