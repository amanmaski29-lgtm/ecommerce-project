<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("../api/db.php");
include("../vendor/autoload.php");
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_GET['token'];

try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
  $qnt = $_GET['qnt'];
  $city = $_GET['city'];
  $state = $_GET['state'];
  $country = $_GET['country'];
  $pincode = $_GET['pincode'];
  $price = $_GET['price'];
  $productid = $_GET['productid'];
  $api_key = 'rzp_test_T8W2BvYIfqhScQ';
  $api_secret = 'vLxe6idOzCApgQdeDVyXuJ4Z';
  $api = new Api($api_key, $api_secret);

  // Check if payment is successful
  $success = true;

  $error = null;

  // Get the payment ID and the signature from the callback
  $payment_id = $_POST['razorpay_payment_id'];
  $razorpay_signature = $_POST['razorpay_signature'];
  $checkPayment = "SELECT * FROM payments WHERE paymentid='$payment_id'";
  $paymentRes = $db->query($checkPayment);
   // echo $payment_id;
  if ($paymentRes->num_rows > 0) {
    Header("Location:http://localhost/aman/ecommerce/index.php");
    exit();
  }

  try {
      // Verify the payment
      $attributes = array(
          'razorpay_order_id' => $_POST['razorpay_order_id'],
          'razorpay_payment_id' => $payment_id,
          'razorpay_signature' => $razorpay_signature
      );
      $api->utility->verifyPaymentSignature($attributes);
  } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
      $success = false;
      $error = 'Razorpay Signature Verification Failed';
  }

  if ($success) {
      // Payment is successful, update your database or perform other actions

      // Fetch the payment details
      $payment = $api->payment->fetch($payment_id);

      // You can access payment details like $payment->amount, $payment->status, etc.
      $amount_paid = $payment->amount / 100; // Convert amount from paise to rupees

      $newPayment = "INSERT INTO payments(userid,productid,productqnt,paymentid,city,state,country,pincode,product_price)
        VALUES('$userid','$productid','$qnt','$payment_id','$city','$state','$country','$pincode','$price')";
        $paymentcheck = $db->query($newPayment);
        if ($paymentcheck) {
          http_response_code(200);
          echo "Payment Success";
        }else {
          http_response_code(501);
          echo "Payment Error";
        }
  } else {
      // Payment failed, handle accordingly
      echo "Payment Failed! Error: $error";
  }
}else {
  http_response_code(401);
  echo json_encode(["msg"=>"unauthorized !!"]);
}
} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  echo json_encode(["msg"=>$msg]);
}

 ?>
