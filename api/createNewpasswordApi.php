<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../vendor/autoload.php");
$key = "mnbvczxcvblkjhgfasdfghmnbvcxzasdfghjmnbvcxzasdfgh";
$token = $_POST['token'];
$newpass = md5($_POST['newpassword']);
$cnfpass = md5($_POST['cnfpassword']);
if($newpass!=$cnfpass){
  echo "password not eqal same";
  exit();
}
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $email = $decoded->email;
  $sqlcode = "SELECT email FROM users WHERE email='$email'";
  $response = $db->query($sqlcode);
  if($response->num_rows > 0){
    $updatecode = "UPDATE users SET password='$cnfpass' WHERE email='$email'";
    $showresult = $db->query($updatecode);
    http_response_code(200);
    echo "forgot password success";
  }else{
    http_response_code(404);
    echo "email not found";
  }



} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  echo json_encode(["msg"=>$msg]);
}

 ?>
