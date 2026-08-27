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
  $sqlCode = "SELECT * FROM category WHERE userid='$userid' AND id='$id'";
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
