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
  $image = $_POST['image'];
  $title = $_POST['title'];
  $description = $_POST['description'];

  $checkData = "SELECT COUNT(id) AS result FROM showcase";
  $response = $db->query($checkData);
  $data = $response->fetch_assoc();
  if ($data['result'] < 3) {
    $storeCode = "INSERT INTO showcase(title,description,image_link)
    VALUES('$title','$description','$image')";
    $db->query($storeCode);
    http_response_code(200);
    echo "Showcase Created";
  }else {
    http_response_code(409);
    echo json_encode(["msg"=>"Showcase not created only allow 3 showcase"]);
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
