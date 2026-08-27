<?php
// Include the Razorpay PHP library
// require('razorpay-php/Razorpay.php');
// use Razorpay\Api\Api;
include("../vendor/autoload.php");
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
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
  if ($productRes->num_rows > 0) {
    $productData = $productRes->fetch_assoc();
    $price = intval($productData['price'])*intval($qnt);
    $payment_id = "payment_id_".time();
    $newPayment = "INSERT INTO payments(userid,productid,productqnt,paymentid,city,state,country,pincode,product_price,payment_method)
    VALUES('$userid','$productid','$qnt','$payment_id','$city','$state','$country','$pincode','$price','cod')";

    $paymentcheck = $db->query($newPayment);

    $productData = "SELECT * FROM products WHERE id='$productid'";
    $productRes = $db->query($productData);
    $productData = $productRes->fetch_assoc();
    $stock = $productData['qty']-$qnt;
    $updateStock = "UPDATE products set qty='$stock' WHERE id='$productid'";
    $db->query($updateStock);
    if ($paymentcheck) {
      http_response_code(200);
      echo "Payment Success";
    }else {
      http_response_code(501);
      echo "Payment error";
    }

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
  header("Location:http://localhost/pooja/ecommerce/index.php");
}


?>
