<?php
include("db.php");
$sqlcode = "SELECT * FROM trendingproducts ORDER BY RAND() LIMIT 3";
$response = $db->query($sqlcode);
$tmpdata = [];
while ($data = $response->fetch_assoc()) {
  $tmpdata[] = $data;
}
// print_r($tmpdata);
http_response_code(200);
echo json_encode($tmpdata);

 ?>
