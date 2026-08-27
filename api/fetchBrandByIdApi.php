<?php
include("db.php");
$catid = $_GET['cat_id'];
$sqlCode = "SELECT * FROM brands WHERE cat_id='$catid'";
$response = $db->query($sqlCode);
$allData = [];
while($data = $response->fetch_assoc()) {
 array_push($allData,$data);
}
if (count($allData)>0) {
http_response_code(200);
echo json_encode($allData);

}else {
  http_response_code(404);
  echo "data not found !!";
};
 ?>
