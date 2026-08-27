<?php
use Firebase\JWT\JWT;
use Firebase\JWT\key;
include("db.php");
include("../../vendor/autoload.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_GET['token'];
try {
  $decoded = JWT::decode($token, new Key($key, 'HS256'));
  $userid = $decoded->id;
  if ($decoded->role=="admin") {
$counterUser = "SELECT COUNT(id) AS result FROM `user` WHERE role <> 'admin'";
$userRes = $db->query($counterUser);
$userData = $userRes->fetch_assoc();
$numOfUser = $userData['result'];

$totalIncomQuery = "SELECT SUM(product_price) AS result FROM payments";
$totalIncomRes = $db->query($totalIncomQuery);
$totalIncomData = $totalIncomRes->fetch_assoc();
$totalIncom = $totalIncomData['result'];

$codQuery = "SELECT SUM(product_price) AS result FROM payments WHERE payment_method='Cod'";
$codRes = $db->query($codQuery);
$codData = $codRes->fetch_assoc();
$codPayment = $codData['result'];

$onlineQuery = "SELECT SUM(product_price) AS result FROM payments WHERE payment_method='online'";
$onlineRes = $db->query($onlineQuery);
$onlineData = $onlineRes->fetch_assoc();
$onlinePayment = $onlineData['result'];

$deliverQuery = "SELECT SUM(product_price) AS result FROM payments WHERE payment_method='online'";
$deliverRes = $db->query($onlineQuery);
$deliverData = $onlineRes->fetch_assoc();
$deliverPayment = $deliverData['result'];

$previousDate = new DateTime();
$previousDate->modify('-30 days');
$previousDate = $previousDate->format('y-m-d');
echo $previousDate;

$monthIncom = "SELECT SUM(product_price) AS result FROM 'payments' WHERE 'purchasedate'>='$previousDate'";
$monthIncomRes = $db->query($monthIncom);
$monthlyData = $monthIncomRes->fetch_assoc();
$mincom = $monthlyData['result'];
$todayDate = new DateTime();
$todayDate-> format('y-m-d');
$res = ["users"=>$numOfUser,"total_income"=>$totalIncom,"cod_payment"=>$codPayment,"monthly_incom"=>$mincom];
http_response_code(200);
echo json_encode($res);
 ?>
