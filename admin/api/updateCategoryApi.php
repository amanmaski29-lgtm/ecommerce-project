<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));

if ($decoded->role=="admin") {
  $userid = $decoded->id;
  $id = $_POST['id'];
  $newcategory = $_POST['category'];
  $updateCode = "UPDATE category SET category='$newcategory'
   WHERE id='$id' AND userid='$userid'";
    $db->query($updateCode);
   http_response_code(200);
   echo json_encode(["msg"=>"update success !!"]);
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
