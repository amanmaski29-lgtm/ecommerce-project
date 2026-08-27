<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
include("db.php");
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));

if ($decoded->role=="admin") {
  $userid = $decoded->id;
  $id = $_POST['id'];
  $catid = $_POST['catid'];
  $brand = $_POST['brand'];
  $updateCode = "UPDATE brands SET cat_id='$catid',brand='$brand'
  WHERE id='$id' AND userid='$userid'";
 $db->query($updateCode);
 http_response_code(200);
 echo "update success";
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
