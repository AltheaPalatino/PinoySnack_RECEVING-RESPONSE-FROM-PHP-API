<?php
header("Content-Type: application/json");

$price = $_POST['price'] ?? null;
$cash = $_POST['cash'] ?? null;
$quantity = $_POST['quantity'] ?? null;

if (empty($cash) || empty($quantity)) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter both cash and quantity."
    ]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Not enough cash. Total is ₱$total."
    ]);
} else {
    $change = $cash - $total;
    echo json_encode([
        "success" => true,
        "message" => "Transaction successful! Your change is ₱$change."
    ]);
}
?>
