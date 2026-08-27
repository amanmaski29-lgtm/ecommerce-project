<?php
include("db.php");
$brandid = $_GET['brandid'];

$sqlCode = "SELECT products.*, brands.brand,category.category FROM products
LEFT JOIN brands ON products.brand_id=brands.id
LEFT JOIN category ON brands.cat_id=category.id
WHERE products.brand_id='$brandid'";
$res = $db->query($sqlCode);
$allData=[];
if ($res->num_rows > 0) {
  while ($data = $res->fetch_assoc()) {
    array_push($allData,$data);
  }
  http_response_code(200);
  echo json_encode($allData);
} else {
  http_response_code(404);
  echo "data not found";
}

 ?>
