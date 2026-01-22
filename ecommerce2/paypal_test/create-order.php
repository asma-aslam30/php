<?php
header('Content-Type: application/json');

// Dummy order id — simulate PayPal order creation
echo json_encode([
  'id' => 'DUMMY_ORDER_' . rand(1000, 9999)
]);
?>
