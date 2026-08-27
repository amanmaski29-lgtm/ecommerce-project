<?php
include("db.php");

$sqlCode = "SELECT * FROM showcase";
$response = $db->query($sqlCode);
$tmpData = [];
while ($data = $response->fetch_assoc()) {
  array_push($tmpData,$data);
}

if (count($tmpData) > 0) {
  http_response_code(200);
  echo json_encode($tmpData);
  
} else{
  http_response_code(200);
  echo json_encode(["msg"=>"data not found"]);
}

 ?>
