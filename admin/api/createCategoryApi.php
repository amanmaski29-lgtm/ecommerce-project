<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="admin") {
   $category = $_POST['category'];
   $checkCode = "SELECT * FROM category WHERE category='$category'
   AND userid='$userid'";
   $response = $db->query($checkCode);
   if ($response->num_rows > 0) {
     http_response_code(409);
     echo "category exists";
     exit();
   }
   $sqlCode = "INSERT INTO category (category,userid)
   VALUES('$category','$userid')";
   $db->query($sqlCode);
   echo "success";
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
