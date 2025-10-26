<?php
// models/Restaurant.php
namespace App\Models;

include_once __DIR__ . '/../config/config.php';

class Restaurant {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // =========================
    // Add a new restaurant
    // =========================
    public function addRestaurant($user_id, $name, $address, $contact, $subscription_plan, $status = 'pending') {
        // Ensure user_id exists in users table
        $checkUser = $this->conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
        $checkUser->bind_param("i", $user_id);
        $checkUser->execute();
        $result = $checkUser->get_result();
        if ($result->num_rows === 0) {
            return "Invalid user_id. User does not exist.";
        }

        // Insert restaurant
        $stmt = $this->conn->prepare("
            INSERT INTO restaurants (user_id, name, address, contact, subscription_plan, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isssis", $user_id, $name, $address, $contact, $subscription_plan, $status);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Registration successful!'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => "Registration failed: $error"];
        }
    }

    // =========================
    // Get all restaurants
    // =========================
    public function getAllRestaurants() {
        $query = "
            SELECT r.*, u.name AS owner_name, u.email AS owner_email, s.name AS plan_name
            FROM restaurants r
            JOIN users u ON r.user_id = u.user_id
            LEFT JOIN subscriptions s ON r.subscription_plan = s.plan_id
            ORDER BY r.restaurant_id ASC
        ";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // =========================
    // Get restaurant by ID
    // =========================
    public function getRestaurantById($restaurant_id) {
        $stmt = $this->conn->prepare("
            SELECT r.*, u.name AS owner_name, u.email AS owner_email, s.name AS plan_name
            FROM restaurants r
            JOIN users u ON r.user_id = u.user_id
            LEFT JOIN subscriptions s ON r.subscription_plan = s.plan_id
            WHERE r.restaurant_id = ?
        ");
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    // App/Models/Restaurant.php

public function countRestaurants() {
    $result = $this->conn->query("SELECT COUNT(*) AS total FROM restaurants");
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}


    // =========================
    // Update restaurant
    // =========================
    public function updateRestaurant($restaurant_id, $name, $address, $contact, $subscription_plan, $status) {
        $stmt = $this->conn->prepare("
            UPDATE restaurants
            SET name = ?, address = ?, contact = ?, subscription_plan = ?, status = ?
            WHERE restaurant_id = ?
        ");
        $stmt->bind_param("sssisi", $name, $address, $contact, $subscription_plan, $status, $restaurant_id);
        return $stmt->execute() ? true : $stmt->error;
    }

    // =========================
    // Delete restaurant
    // =========================
    public function deleteRestaurant($restaurant_id) {
        $stmt = $this->conn->prepare("DELETE FROM restaurants WHERE restaurant_id = ?");
        $stmt->bind_param("i", $restaurant_id);
        return $stmt->execute() ? true : $stmt->error;
    }

    // =========================
    // Approve or suspend restaurant
    // =========================
    public function changeStatus($restaurant_id, $status) {
        $allowed = ['pending', 'active', 'suspended'];
        if (!in_array($status, $allowed)) {
            return "Invalid status value.";
        }

        $stmt = $this->conn->prepare("UPDATE restaurants SET status = ? WHERE restaurant_id = ?");
        $stmt->bind_param("si", $status, $restaurant_id);
        return $stmt->execute() ? true : $stmt->error;
    }

    // =========================
    // Count restaurants by status (for admin dashboard)
    // =========================
    public function countRestaurantsByStatus() {
        $query = "
            SELECT status, COUNT(*) AS count
            FROM restaurants
            GROUP BY status
        ";
        $result = $this->conn->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[$row['status']] = $row['count'];
        }
        return $data;
    }
}
