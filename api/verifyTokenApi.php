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
http_response_code(200);
echo "Verification Success";
}else {
  http_response_code(401);
  echo "Verification Failed";
}
} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  echo json_encode(["msg"=>$msg]);
}

 ?>
