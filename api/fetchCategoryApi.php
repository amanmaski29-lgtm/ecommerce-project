<?php
include("db.php");
$sqlCode = "SELECT * FROM category ";
$response = $db->query($sqlCode);
$allData = [];
while($data = $response->fetch_assoc()) {
 array_push($allData,$data);
}
http_response_code(200);
echo json_encode($allData);
 ?>
