<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../vendor/autoload.php");
$key = "ewqierowioifoweflksjgldlgklnadfafsfffsflkl3234";
$token = $_POST['token'];
$productid = $_POST['productid'];
$qnt = isset($_POST['quantity']) ? $_POST['quantity'] : 1 ;
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="user") {
$checkproduct = "SELECT * FROM cards WHERE userid='$userid' AND productid='$productid'";
$responsePro = $db->query($checkproduct);
if ($responsePro->num_rows > 0) {
  $data = $responsePro->fetch_assoc();
  $quantity = $data['qnt']+1;
  $update = "UPDATE cards SET qnt='$quantity' WHERE userid='$userid'
  AND productid='$productid'";
 $response = $db->query($update);
 if ($response) {
   http_response_code(200);
   echo "Product added into card";
 }else {
   http_response_code(501);
   echo "Internal Error";
 }

}else {
  $newCard = "INSERT INTO cards (userid,productid,qnt)
  VALUES('$userid','$productid','$quantity')";
  $response = $db->query($newCard);
  if ($response) {
    http_response_code(200);
    echo "Product added into card";
  }else {
    http_response_code(501);
    echo "Internal Error";
  }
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
