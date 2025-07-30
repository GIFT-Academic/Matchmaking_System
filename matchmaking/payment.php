<?php
session_start();
include 'connection.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch the user_id from the session
    $userId = $_SESSION['user_id']; 

    // Check if the user_id is set
    if (isset($userId)) {
        $currentDate = date('Y-m-d');
        $amount = 1999;
        $status = 'Paid';

        // Prepare the SQL statement to insert into the payment table
        $paymentSql = "INSERT INTO payment (userId, date, amount, status) VALUES ('$userId', '$currentDate', '$amount', '$status')";

        // Execute the payment query
        if (mysqli_query($connection, $paymentSql)) {
            // Prepare the SQL statement to update the user table
            $updateSql = "UPDATE user SET profileStatus = 'active' WHERE userId = '$userId'";

            // Execute the update query
            if (mysqli_query($connection, $updateSql)) {
                // Redirect to profile.php after successful insertion and update
                header("Location: profile.php");
                exit();
            } else {
                echo "Error updating profile status: " . mysqli_error($connection);
            }
        } else {
            echo "Error inserting payment record: " . mysqli_error($connection);
        }
    } else {
        echo "User ID not found in session.";
    }

    // Close the database connection
    mysqli_close($connection);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>payment</title>
  <link rel="stylesheet" href="styleForPayment.css">

</head>
<body>
  <main id="main" class="inner account-checkout">
    <section id="account-cart" class="checkout">
      Cart
      <table id="cart-list"></table>
    </section>
    <section class="order-form">
      <div class="pay-container">
        <form class="checkout-form" name="formCheckout"  method="post">
          <div class="checkout-panel">
            <div class="panel-body">
              <h2 class="title">Payment</h2>
              <p>Accepted payment through Cards</p>
              <div class="payment-method">
                <label for="card" class="method card">
                  <div class="card-logos">
                    <img src="https://designmodo.com/demo/checkout-panel/img/visa_logo.png"/>
                    <img src="https://designmodo.com/demo/checkout-panel/img/mastercard_logo.png"/>
                  </div>
                  <div class="radio-input">
                    <input id="card" type="radio" name="payment">
                    Pay Rs.1999 with credit card
                  </div>
                </label>
                <label for="paypal" class="method paypal">
                  <img src="https://designmodo.com/demo/checkout-panel/img/paypal_logo.png"/>
                  <div class="radio-input">
                    <input id="paypal" type="radio" name="payment">
                    Pay Rs.1999 with PayPal
                  </div>
                </label>
              </div>
              <div class="input-fields">
                <div class="column-1">
                  <label for="cardholder">Cardholder's Name</label>
                  <input type="text" id="cardholder" required placeholder="Full Name"/>
                  <div class="small-inputs">
                    <div>
                      <label for="date">Valid thru</label>
                      <input type="text" id="date" placeholder="MM / YY" required/>
                    </div>
                    <div>
                      <label for="verification">CVV / CVC *</label>
                      <input type="number" id="verification" required placeholder="XXX"/>
                    </div>
                  </div>
                </div>
                <div class="column-2">
                  <label for="cardnumber">Card Number</label>
                  <input type="number" id="cardnumber" required placeholder="XXXX-XXXX-XXXX-XXXX"/>
                  <span class="info">* CVV or CVC is the card security code, unique three digits number on the back of your card separate from its number.</span>
                </div>
              </div>
              <div class="payment-button">
                <button id="pay-button">Make Payment</button>
              </div>
            </div>
            <div class="panel-footer">
              <button type="button" class="btn back-btn">Back</button>
            </div>
          </div>
          <div id="payment-success-popup">
            <div class="popup-content">
                <div class="checkmark">&#10004;</div>
                <h2>Payment Succeeded!</h2>
                <button type="submit" class="close-popup">Close</button>
              </div>
            </div>
        </form>
      </div>
    </section>
  </main>
  
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#pay-button').on('click', function(event) {
        event.preventDefault(); 
        setTimeout(function() {
          $('#payment-success-popup').addClass('active');
        }, 500);
      });

      $('#payment-success-popup .close-popup').on('click', function() {
        $('#payment-success-popup').removeClass('active');
      });

      document.querySelector('.back-btn').addEventListener('click', function() {
        window.location.href = 'paymentplans.php';
      });

      document.querySelector('.next-btn').addEventListener('click', function() {
        window.location.href = 'profile.php';
      });

      console.log('JavaScript is working');
    });
  </script>
</body>
</html>
