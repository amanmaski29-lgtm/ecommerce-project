<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("db.php");
include("../../vendor/autoload.php");
$key = "dfghjk098cvbnm5678fghjjkvbnmzxcvbnmlkjhgfdsaqwertyu";
$token = $_GET['token'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $email = $decoded->email;
  $sqlCode = "DELETE FROM subscribers WHERE email='$email'";
  $db->query($sqlCode);
     http_response_code(200);
     echo "unsubscribed";
} catch (\Exception $e) {
  $msg = $e->getMessage();
  http_response_code(401);
  echo json_encode(["msg"=>"Invalid request try again"]);
}

 ?>
