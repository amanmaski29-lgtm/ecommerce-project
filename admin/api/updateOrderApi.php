<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
$id = $_POST['id'];
$status = $_POST['status'];

try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="admin") {
  $updateStatus = "UPDATE payments SET productstatus='$status' WHERE id='$id'";
  $db->query($updateStatus);
  http_response_code(200);
  echo "Status updated";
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
