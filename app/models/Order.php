<?php
namespace App\Models;

use PDO;

class Order {
    private $conn;
    private bool $isPdo;

    public function __construct($db) {
        $this->conn = $db;
        $this->isPdo = ($db instanceof PDO);
    }

    /**
     * Fetch complete order info including customer, restaurant, and items
     */
    public function getOrderDetails(int $order_id): ?array {
        $order = $this->fetchOrder($order_id);
        if (!$order) return null;

        $order['items'] = $this->fetchOrderItems($order_id);
        return $order;
    }

    /**
     * Fetch all orders for a specific user
     */
    public function getUserOrders(int $user_id): array {
        $query = "
            SELECT 
                o.order_id, o.status, o.total_amount, o.order_time, o.payment_method,
                r.name AS restaurant_name,
                GROUP_CONCAT(CONCAT(m.name, ' Q', oi.quantity) SEPARATOR ', ') AS items
            FROM orders o
            JOIN order_items oi ON o.order_id = oi.order_id
            JOIN menu_items m ON oi.item_id = m.item_id
            JOIN restaurants r ON o.restaurant_id = r.restaurant_id
            WHERE o.customer_id = ?
            GROUP BY o.order_id
            ORDER BY o.order_time DESC
        ";

        if ($this->isPdo) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $rows = [];
            while ($r = $res->fetch_assoc()) $rows[] = $r;
            return $rows;
        }
    }

    /**
     * Fetch all orders for a specific restaurant
     */
public function getOrdersByRestaurant(int $restaurant_id): array {
    $query = "
        SELECT 
            o.order_id, 
            o.customer_id, 
            o.total_amount, 
            o.status, 
            o.order_time,
            u.name AS customer_name, 
            u.phone AS customer_phone, 
            u.email AS customer_email,
            GROUP_CONCAT(CONCAT(mi.name, ' x', oi.quantity) SEPARATOR ', ') AS items
        FROM orders o
        JOIN users u ON o.customer_id = u.user_id
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN menu_items mi ON oi.item_id = mi.item_id
        WHERE o.restaurant_id = ?
        GROUP BY o.order_id
        ORDER BY o.order_time DESC
    ";

    if ($this->isPdo) {
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$restaurant_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }
}
public function getOrderTracking($order_id) {
    $stmt = $this->conn->prepare("
        SELECT o.status, da.partner_id, dp.name AS partner_name, pl.lat, pl.lng
        FROM orders o
        LEFT JOIN delivery_assignments da ON o.order_id = da.order_id
        LEFT JOIN delivery_partners dp ON da.partner_id = dp.partner_id
        LEFT JOIN partner_locations pl ON da.partner_id = pl.partner_id
        WHERE o.order_id=?
        ORDER BY pl.recorded_at DESC LIMIT 1
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $data;
}
// Update order status
    public function updateStatus($order_id, $status) {
        $stmt = $this->conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
        $stmt->bind_param("si", $status, $order_id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $stmt->close();
            return false;
        }
    }

    // Optional: Get order details (useful for tracking)
    public function getOrderById($order_id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE order_id=?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result;
    }


    /**
     * Cancel an order for a user (only pending orders)
     */
    public function cancelOrder(int $order_id, int $user_id): int {
        $query = "
            UPDATE orders
            SET status = 'Cancelled'
            WHERE order_id = ? AND customer_id = ? AND status = 'Pending'
        ";

        if ($this->isPdo) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$order_id, $user_id]);
            return $stmt->rowCount();
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ii", $order_id, $user_id);
            $stmt->execute();
            return $stmt->affected_rows;
        }
    }

    /* ======= Private Helper Methods ======= */

    /**
     * Fetch basic order info
     */
    private function fetchOrder(int $order_id): ?array {
        $query = "
            SELECT 
                o.order_id, o.total_amount, o.status, o.payment_method,
                o.order_time, o.delivery_time,
                c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone,
                r.name AS restaurant_name, r.address AS restaurant_address
            FROM orders o
            JOIN users c ON o.customer_id = c.user_id
            JOIN restaurants r ON o.restaurant_id = r.restaurant_id
            WHERE o.order_id = ?
            LIMIT 1
        ";

        if ($this->isPdo) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$order_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res->fetch_assoc() ?: null;
        }
    }

    /**
     * Fetch all items of a specific order
     */
    private function fetchOrderItems(int $order_id): array {
        $query = "
            SELECT 
                m.name AS item_name, m.image_url, m.description,
                oi.quantity, oi.price
            FROM order_items oi
            JOIN menu_items m ON oi.item_id = m.item_id
            WHERE oi.order_id = ?
        ";

        if ($this->isPdo) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$order_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $items = [];
            while ($row = $res->fetch_assoc()) $items[] = $row;
            return $items;
        }
    }
}
