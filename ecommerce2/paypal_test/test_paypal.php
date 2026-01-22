<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Test PayPal Payment</title>
</head>
<body>
  <h2>Dummy PayPal Payment (Test Mode)</h2>
  <p>Amount: $10.00</p>

  <!-- PayPal SDK -->
  <!-- <script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD"></script> -->
  <script src="https://www.sandbox.paypal.com/sdk/js?client-id=Afr9lCnGBJzTyza4J-ZIfF0NF2TxfgSqk8rZCE2pb0Z5_8QafJgebmyCDYtB8-bQ1ar20jRqEErocOBX&currency=USD"></script>


  <div id="paypal-button-container"></div>

  <script>
    paypal.Buttons({
      // Create Order
      createOrder: function() {
        return fetch("create-order.php", {
          method: "POST"
        })
        .then(function(res) {
          return res.json();
        })
        .then(function(data) {
          console.log("Order Created:", data.id);
          return data.id;
        });
      },

      // On Approve
      onApprove: function(data) {
        alert("✅ Payment successful!\nOrder ID: " + data.orderID);
        console.log("Payment Approved:", data);
      },

      // On Error
      onError: function(err) {
        console.error("❌ PayPal Error:", err);
        alert("Something went wrong during payment!");
      }

    }).render("#paypal-button-container");
  </script>
</body>
</html>
