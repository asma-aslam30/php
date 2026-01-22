 
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

 
$clientId = "Afr9lCnGBJzTyza4J-ZIfF0NF2TxfgSqk8rZCE2pb0Z5_8QafJgebmyCDYtB8-bQ1ar20jRqEErocOBX";
$secret = "EMeC47uyh7qK7-Sz_OEfcFTbzIb0ZTd8HBgmD3G7WUnS5KmLyQk9laN4TbchTzjSXPeoWCI-DdJR6_ri";
// STEP 1: Get Access Token
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $secret);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    exit;
}

$result = json_decode($response, true);
if (!isset($result["access_token"])) {
    echo json_encode(["error" => "Access token not generated", "response" => $response]);
    exit;
}

$accessToken = $result["access_token"];
curl_close($ch);

// STEP 2: Create Order
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v2/checkout/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'intent' => 'CAPTURE',
    'purchase_units' => [[
        'amount' => [
            'currency_code' => 'USD',
            'value' => '10.00'
        ]
    ]]
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $accessToken"
]);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    exit;
}

curl_close($ch);

header('Content-Type: application/json');
echo $response;

