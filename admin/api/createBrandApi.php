<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
$brand = $_POST['brand'];
$catid = $_POST['catid'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="admin") {
   $checkbrand = "SELECT * FROM brands WHERE brand='$brand' AND userid='$userid'";
   $checkRes = $db->query($checkbrand);
   if ($checkRes->num_rows > 0) {
     http_response_code(409);
     echo "brand exists";
     exit();
   }else {
     $sqlCode = "INSERT INTO brands (userid,cat_id,brand)
     VALUES('$userid','$catid','$brand')";
     $db->query($sqlCode);
     http_response_code(200);
     echo "brand created";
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
