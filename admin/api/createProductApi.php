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
   $allimages = $_POST['images'];
   $front_pic = $allimages['front_pic'];
   $back_pic = $allimages['back_pic'];
   $top_pic = $allimages['top_pic'];
   $bottom_pic = $allimages['bottom_pic'];
   $title = strtolower($_POST['title']);
   $brand = $_POST['brand'];
   $price = $_POST['price'];
   $discount = $_POST['discount'];
   $quantity = $_POST['quantity'];
   $description = $_POST['description'];
   $checkProduct = "SELECT id FROM products WHERE brand_id='$brand' AND title='$title'
   AND userid='$userid'";
   $res = $db->query($checkProduct);
   if ($res->num_rows > 0) {
     http_response_code(409);
     echo "duplicate entry";
   } else {
     $newProduct = "INSERT INTO products(title,brand_id,description,price,qty,
     front_picture,back_picture,top_picture,bottom_picture,discount,userid)
     VALUES('$title','$brand','$description','$price','$quantity','$front_pic','$back_pic',
     '$top_pic','$bottom_pic','$discount','$userid')";
     $db->query($newProduct);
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
