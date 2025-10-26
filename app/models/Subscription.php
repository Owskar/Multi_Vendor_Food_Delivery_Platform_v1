<?php
namespace App\Models;

class Subscription {
    private $conn;
    private $table = 'subscriptions';

    public function __construct($db) {
        $this->conn = $db;
    }

    // =====================
    // Get all subscription plans
    // =====================
    public function getAllPlans(): array {
    $result = $this->conn->query("SELECT plan_id, name, price FROM subscriptions ORDER BY plan_id ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}


    // =====================
    // Get a single plan by ID
    // =====================
    public function getPlanById($plan_id) {
        $stmt = $this->conn->prepare("SELECT plan_id, name, price, duration FROM " . $this->table . " WHERE plan_id = ?");
        $stmt->bind_param("i", $plan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $plan = $result->fetch_assoc();
        $stmt->close();
        return $plan;
    }
}
