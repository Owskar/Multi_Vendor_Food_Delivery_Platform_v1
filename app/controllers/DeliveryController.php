<?php
namespace App\Controllers;
require_once __DIR__ . '/../models/DeliveryPartner.php';
require_once __DIR__ . '/../models/Order.php';
use App\Models\DeliveryPartner;
use App\Models\Order;

class DeliveryController {
    private $deliveryPartner;
    private $order;

    public function __construct($conn) {
        $this->deliveryPartner = new DeliveryPartner($conn);
        $this->order = new Order($conn);
    }

    public function assignPartner($order_id, $partner_id) {
        $this->deliveryPartner->assignToOrder($order_id, $partner_id);
        $this->order->updateStatus($order_id, 'assigned');
        echo json_encode(['success' => true]);
    }

    public function updatePartnerLocation($partner_id, $lat, $lng) {
        $this->deliveryPartner->updateLocation($partner_id, $lat, $lng);
        echo json_encode(['success' => true]);
    }

    public function markDelivered($order_id, $partner_id) {
        $this->deliveryPartner->markDelivered($order_id, $partner_id);
        $this->order->updateStatus($order_id, 'delivered');
        echo json_encode(['success' => true]);
    }

    public function trackOrder($order_id) {
        $tracking = $this->order->getOrderTracking($order_id);
        echo json_encode($tracking);
    }
}
