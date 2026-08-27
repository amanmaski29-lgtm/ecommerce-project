<?php
include("db.php");
$sqlCode = "SELECT
products.title,
products.top_picture,
products.id,
brands.brand,
products.description,
products.price
 FROM products
LEFT JOIN brands ON products.brand_id=brands.id
LEFT JOIN category ON brands.cat_id = category.id ORDER BY RAND() LIMIT 12";
$response = $db->query($sqlCode);
// print_r($response);
$allData = [];
while ($data = $response->fetch_assoc()) {
  $allData[] = $data;
}
http_response_code(200);
echo json_encode($allData);
 ?>
