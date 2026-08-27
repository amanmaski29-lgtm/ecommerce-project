<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../vendor/autoload.php");
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_POST['token'];

try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
$sqlcode = "SELECT cards.qnt,products.title,products.description,products.price,products.id
AS productid,
cards.id AS cardid,
products.front_picture,
brands.brand
FROM cards
LEFT JOIN products ON products.id=cards.productid
LEFT JOIN brands ON brands.id=products.brand_id
WHERE cards.userid='$userid'";
$res = $db->query($sqlcode);
if ($res->num_rows > 0) {
  $allData = [];
  while ($data = $res->fetch_assoc()) {
    $allData[] = $data;
  }
  http_response_code(200);
  echo json_encode($allData);
}else {
  http_response_code(404);
  echo "cart is empty";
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
