<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../vendor/autoload.php");
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_GET['token'];
$productid = $_GET['id'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
$productDetails = "SELECT products.*,category.category,brands.brand FROM products
LEFT JOIN brands ON brands.id=products.brand_id
LEFT JOIN category ON brands.cat_id=category.id
WHERE products.id='$productid'";
$productRes = $db->query($productDetails);
if($productRes->num_rows > 0) {
  $productData = $productRes->fetch_assoc();
  http_response_code(200);
  echo json_encode($productData);
}else {
  http_response_code(404);
  echo "Product not found";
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
