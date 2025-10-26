<?php
namespace App\Models;
require_once __DIR__ . '/../../config/config.php';

class DeliveryPartner {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAvailablePartners() {
        $stmt = $this->conn->prepare("SELECT * FROM delivery_partners WHERE status='available'");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function assignToOrder($order_id, $partner_id) {
        $stmt = $this->conn->prepare("INSERT INTO delivery_assignments (order_id, partner_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $order_id, $partner_id);
        $stmt->execute();
        $stmt->close();

        // Update partner status to busy
        $stmt = $this->conn->prepare("UPDATE delivery_partners SET status='busy' WHERE partner_id=?");
        $stmt->bind_param("i", $partner_id);
        $stmt->execute();
        $stmt->close();
    }

    public function updateLocation($partner_id, $lat, $lng) {
        $stmt = $this->conn->prepare("INSERT INTO partner_locations (partner_id, lat, lng) VALUES (?, ?, ?)");
        $stmt->bind_param("idd", $partner_id, $lat, $lng);
        $stmt->execute();
        $stmt->close();
    }

    public function markDelivered($order_id, $partner_id) {
        $stmt = $this->conn->prepare("UPDATE delivery_assignments SET delivery_status='delivered' WHERE order_id=? AND partner_id=?");
        $stmt->bind_param("ii", $order_id, $partner_id);
        $stmt->execute();
        $stmt->close();

        // Update partner status to available
        $stmt = $this->conn->prepare("UPDATE delivery_partners SET status='available' WHERE partner_id=?");
        $stmt->bind_param("i", $partner_id);
        $stmt->execute();
        $stmt->close();
    }
}
