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
$pictureData = $_FILES['picture'];
$binary = $pictureData['tmp_name'];
$name = $pictureData['name'];
$pathdetails = pathinfo($name);
// print_r($pathdetails);
$ext = $pathdetails['extension'];
// print_r($ext);
$randomnum = rand(1,999999);
// print_r($randomnum);
$filename = $randomnum.".".$ext;
// print_r($filename);
move_uploaded_file($binary,"../../uploads/".$filename);
http_response_code(200);
echo json_encode(["msg"=>"image uploaded","name"=>$filename]);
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
