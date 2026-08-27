<?php
include("db.php");
$sqlCode = "SELECT * FROM domain";
$res = $db->query($sqlCode);
if ($res->num_rows > 0) {
  $data = $res->fetch_assoc();
  http_response_code(200);
  echo json_encode($data);
}else {
  http_response_code(404);
  echo "Domain not Created";
}

 ?>
