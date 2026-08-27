<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../vendor/autoload.php");
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_GET['token'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
$orderProduct = "SELECT payments.productstatus,payments.productqnt,payments.product_price,payments.payment_method,products.title,products.front_picture,
brands.brand FROM payments
LEFT JOIN products ON products.id = payments.productid
LEFT JOIN brands ON brands.id=products.brand_id WHERE payments.userid='$userid'";
$res = $db->query($orderProduct);
$addData=[];
while ($data = $res->fetch_assoc()) {
  array_push($addData,$data);
}
echo json_encode($addData);
}
else {
  http_response_code(401);
  echo json_encode(["msg"=>"not found !!"]);
}
} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  echo json_encode(["msg"=>$msg]);
}

 ?>
