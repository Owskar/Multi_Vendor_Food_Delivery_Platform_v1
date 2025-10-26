<?php
session_start();
include '../../config/config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: /Food_Delivery/public/login.php");
    exit();
}

$address_id = $_GET['id'] ?? null;
if ($address_id) {
    $stmt = $conn->prepare("DELETE FROM addresses WHERE address_id=? AND user_id=?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();
}

header("Location: profile.php?address_deleted=1");
exit();
