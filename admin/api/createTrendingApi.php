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
  $top_left_name = $_POST['top_left_name'];
  $top_left_pic = $_POST['top_left_pic'];
  $bottom_left_name = $_POST['bottom_left_name'];
  $bottom_left_pic = $_POST['bottom_left_pic'];
  $center_name = $_POST['center_name'];
  $center_pic = $_POST['center_pic'];
  $top_right_name = $_POST['top_right_name'];
  $top_right_pic = $_POST['top_right_pic'];
  $bottom_right_name = $_POST['bottom_right_name'];
  $bottom_right_pic = $_POST['bottom_right_pic'];

  $checkproducts = "SELECT * FROM trendingproducts";
  $checkres = $db->query($checkproducts);
  if ($checkres->num_rows == 3) {
    http_response_code(405);
    echo "Only 3 Product allowed";
  }else {
    $createTrending = "INSERT INTO trendingproducts(top_left_name,top_left_pic,
      bottom_left_name,bottom_left_pic,center_name,center_pic,top_right_name,
      top_right_pic,bottom_right_name,bottom_right_pic)
      VALUES('$top_left_name','$top_right_pic','$bottom_left_name','$bottom_left_pic',
      '$center_name','$center_pic','$top_right_name','$top_right_pic',
      '$bottom_right_name','$bottom_right_pic')";
       print_r($createTrending);
      $db->query($createTrending);
      http_response_code(200);
      echo "Product Created";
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
