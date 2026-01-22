<?php
$clientId = "Afr9lCnGBJzTyza4J-ZIfF0NF2TxfgSqk8rZCE2pb0Z5_8QafJgebmyCDYtB8-bQ1ar20jRqEErocOBX";
$secret = "EMeC47uyh7qK7-Sz_OEfcFTbzIb0ZTd8HBgmD3G7WUnS5KmLyQk9laN4TbchTzjSXPeoWCI-DdJR6_ri";

$data = json_decode(file_get_contents("php://input"));
$orderID = $data->orderID;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v2/checkout/orders/$orderID/capture");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $secret);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
$response = curl_exec($ch);
curl_close($ch);

echo $response;
