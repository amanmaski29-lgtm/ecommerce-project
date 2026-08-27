<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_GET['token'];
include("db.php");
try {
$decoded = JWT::decode($token, new Key($key, 'HS256'));
if($decoded->role=="admin") {
$userid = $decoded->id;
$brandid = $_GET['brand_id'];
$sqlCode = "SELECT brands.id,brands.cat_id,brands.brand,category.category FROM `brands`
LEFT JOIN category ON category.id=brands.cat_id WHERE brands.id='$brandid'";
$response = $db->query($sqlCode);
$data = $response->fetch_assoc();
http_response_code(200);
echo json_encode($data);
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
