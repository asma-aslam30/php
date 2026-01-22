<!DOCTYPE html>
<html>
<head>
  <title>PayPal Sandbox Test</title>
  <script src="https://www.paypal.com/sdk/js?client-id=Afr9lCnGBJzTyza4J-ZIfF0NF2TxfgSqk8rZCE2pb0Z5_8QafJgebmyCDYtB8-bQ1ar20jRqEErocOBX&currency=USD"></script>
</head>
<body>
  <h2>PayPal Sandbox Payment Test</h2>
  <div id="paypal-button-container"></div>

  <script>
    paypal.Buttons({
      createOrder: function(data, actions) {
        return fetch('create-order.php', {
          method: 'post'
        }).then(function(res) {
          return res.json();
        }).then(function(data) {
          console.log("Order created:", data);
          return data.id; // 👈 ye order id return honi chahiye
        });
      },

      onApprove: function(data, actions) {
        return fetch('capture-order.php', {
          method: 'post',
          headers: {
            'content-type': 'application/json'
          },
          body: JSON.stringify({
            orderID: data.orderID
          })
        }).then(function(res) {
          return res.json();
        }).then(function(details) {
          alert('Transaction completed by ' + details.payer.name.given_name);
        });
      }

    }).render('#paypal-button-container');
  </script>
</body>
</html>
