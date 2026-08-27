<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include("../../vendor/autoload.php");
include("db.php");
$email = $_POST['email'];
$pass = md5($_POST['password']);
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$checkUser = "SELECT email FROM users WHERE email='$email' AND password='$pass'";
$response = $db->query($checkUser);
if ($response->num_rows > 0) {
  $checkrole = "SELECT email,id FROM users WHERE email='$email' AND password='$pass'
  AND role='admin'";
  $roleres = $db->query($checkrole);
  if ($roleres->num_rows > 0) {
    $userData = $roleres->fetch_assoc();
    $issuedAt = time();
    $expirationTime = $issuedAt + 3600;
    $payload = [
       "id"=>$userData['id'],
       "email" =>$userData['email'],
       "role"=>"admin",
      "exp" =>$expirationTime,
      "iat"=>$issuedAt
    ];
    $token = JWT::encode($payload,$key, 'HS256');
    http_response_code(200);
    echo json_encode(["msg"=>"login success","token"=>$token]);
  }else {
    http_response_code(401);
    echo json_encode(["msg"=>"unAuthenticated !!"]);
  }
}else {
    http_response_code(401);
    echo json_encode(["msg"=>"wrong credentials"]);
  }




 ?>
