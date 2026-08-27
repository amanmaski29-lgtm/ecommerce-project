<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_POST['token'];
$image = $_POST['brand_logo'];
$brand_name = $_POST['brand_name'];
$contactNumber = $_POST['contact_number'];
$contactEmail = $_POST['contact_email'];
$address = $_POST['address'];
$privacyPolicy = addslashes($_POST['privacy_policy']);
$terms = addslashes($_POST['terms_condition']);
$cookiesPolicy= addslashes($_POST['cookies_policy']);
$fax = $_POST['fax'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
if ($decoded->role=="admin") {
  $checkDomain = "SELECT * FROM domain WHERE admin_id='$userid'";
  $domainRes = $db->query($checkDomain);
  if ($domainRes->num_rows > 0) {
    http_response_code(409);
    echo "1 domain only allowed";
  }else {
    $newDomain = "INSERT INTO domain (admin_id,brand_image,brand_name,contact_number,contact_email,
    fax,address,privacy_policy,terms_condition,privacy_cookies)
    VALUES('$userid','$image','$brand_name','$contactNumber','$contactEmail','$fax','$address','$privacyPolicy',
    '$terms','$cookiesPolicy')";
    $res = $db->query($newDomain);
    if ($res) {
      http_response_code(200);
      echo "Domain created";
    }else {
      http_response_code(501);
      echo "internal error";
    }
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
