<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_GET['token'];
$status = $_GET['status'];

try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="admin") {
   $orders = "SELECT concat(city,',',state,',',country,',',pincode)
   AS address,payments.*,products.title,products.price,brands.brand,category.category,
   users.fname
   FROM payments
   LEFT JOIN products ON payments.productid=products.id
   LEFT JOIN brands ON products.brand_id=brands.id
   LEFT JOIN category ON brands.cat_id=category.id
   LEFT JOIN users ON payments.userid=users.id
   WHERE payments.productstatus='$status'
   ";
   $response = $db->query($orders);
   if ($response->num_rows > 0) {
     $allData = [];
     while ($ordersdata = $response->fetch_assoc()) {
       $allData[] = $ordersdata;
     }
     http_response_code(200);
     echo json_encode($allData);

   }else {
    http_response_code(404);
    echo json_encode(["msg"=>"not found"]);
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
