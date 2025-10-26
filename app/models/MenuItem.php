<?php
namespace App\Models;

use App\Helpers\Database;
use mysqli;

class MenuItem {
    private $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function getAllByRestaurant($restaurant_id) {
        $stmt = $this->conn->prepare("SELECT * FROM menu_items WHERE restaurant_id=? ORDER BY created_at DESC");
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $result;
    }
    
    public function getCategories() {
    $stmt = $this->conn->prepare("SELECT category_id, name FROM categories ORDER BY name ASC");
    $stmt->execute();
    $categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $categories;
}

    public function addItem($restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg) {
        $stmt = $this->conn->prepare("
            INSERT INTO menu_items (restaurant_id, name, description, price, image_url, category, rating, is_veg, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("isssdidi", $restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateItem($item_id, $restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg) {
        $stmt = $this->conn->prepare("
            UPDATE menu_items
            SET name=?, description=?, price=?, image_url=?, category=?, rating=?, is_veg=?
            WHERE item_id=? AND restaurant_id=?
        ");
        $stmt->bind_param("ssdsidiii", $name, $description, $price, $image_url, $category, $rating, $is_veg, $item_id, $restaurant_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteItem($item_id, $restaurant_id) {
        $stmt = $this->conn->prepare("DELETE FROM menu_items WHERE item_id=? AND restaurant_id=?");
        $stmt->bind_param("ii", $item_id, $restaurant_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getItem($item_id, $restaurant_id) {
        $stmt = $this->conn->prepare("SELECT * FROM menu_items WHERE item_id=? AND restaurant_id=?");
        $stmt->bind_param("ii", $item_id, $restaurant_id);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $item;
    }
}
