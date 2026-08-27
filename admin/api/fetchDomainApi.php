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
$sqlCode = "SELECT * FROM domain WHERE admin_id='$userid'";
$res = $db->query($sqlCode);
if ($res->num_rows > 0) {
  $data = $res->fetch_assoc();
  http_response_code(200);
  echo json_encode($data);
}else {
  http_response_code(404);
  echo "Domain not Created";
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
