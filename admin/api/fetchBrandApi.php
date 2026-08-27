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
$sqlCode = "SELECT brands.brand,brands.id,category.category FROM brands
LEFT JOIN category ON brands.cat_id = category.id WHERE brands.userid='$userid'";
$response = $db->query($sqlCode);
$allData = [];
while($data = $response->fetch_assoc()){
  array_push($allData,$data);
}
http_response_code(200);
echo json_encode($allData);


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
