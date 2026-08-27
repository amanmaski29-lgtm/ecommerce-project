<?php
// Include the Razorpay PHP library
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("../api/db.php");
include("../vendor/autoload.php");
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_GET['token'];
// echo $token;

try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
  // Initialize Razorpay with your key and secret
  $productid = $_GET['productid'];
  $qnt = $_GET['qnt'];
  $city = $_GET['city'];
  $state = $_GET['state'];
  $country = $_GET['country'];
  $pincode = $_GET['pincode'];
  $api_key = 'rzp_test_T8W2BvYIfqhScQ';
  $api_secret = 'vLxe6idOzCApgQdeDVyXuJ4Z';

  $checkproduct = "SELECT * FROM `products` WHERE id='$productid' AND '$qnt' <= qty";
  $productRes = $db->query($checkproduct);
  // print_r($productRes);
  if ($productRes->num_rows > 0) {
    $productData = $productRes->fetch_assoc();
    // echo $productData;
    $price = intval($productData['price'])*intval($qnt);
    $api = new Api($api_key, $api_secret);
    // Create an order
    $order = $api->order->create([
        'amount' => $price*100, // amount in paise (100 paise = 1 rupee)
        'currency' => 'INR',
        'receipt' => 'order_receipt_12asa3'
    ]);
    // Get the order ID
    $order_id = $order->id;

    // Set your callback URL
    $callback_url = "verify.php?city=".$city."&state=".$state."&country=".$country."&pincode=".$pincode."&qnt=".$qnt."&price=".$price."&token=".$token."&productid=".$productid;

    // Include Razorpay Checkout.js library
    echo '<script src="https://checkout.razorpay.com/v1/checkout.js"></script>';



    // Add a script to handle the payment
    echo '<script>
          var options = {
                key: "' . $api_key . '",
                amount: ' . $order->amount . ',
                currency: "' . $order->currency . '",
                name: "Your Company Name",
                description: "Payment for your order",
                image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                order_id: "' . $order_id . '",
                theme:
                {
                    "color": "#738276"
                },
                callback_url: "' . $callback_url . '"
            };
            var rzp = new Razorpay(options);
            rzp.open();

    </script>';
  }else {
    http_response_code(404);
   echo "not enough stocks";
  }
}else {
  http_response_code(401);
  echo json_encode(["msg"=>"unauthorized !!"]);
}
} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  header("Location:http://localhost/aman/ecommerce/index.php");
}


?>
