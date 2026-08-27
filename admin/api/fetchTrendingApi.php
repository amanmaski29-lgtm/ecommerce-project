<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

include("../../vendor/autoload.php");
include("db.php");
$key = "etyrutuiyiopoipidghjhkjldgfhghjbvnmbmnm";
$token = $_GET['token'];
try {
     $decoded = JWT::decode($token, new Key($key, 'HS256'));
  if ($decoded->role == "admin") {
      $sqlCode = "SELECT * FROM trendingproducts";
        $response = $db->query($sqlCode);
      $tmpData = [];
       while ($data = $response->fetch_assoc()) {
            $tmpData[] = $data;
        }
        if (count($tmpData) > 0) {
            http_response_code(200);
            echo json_encode($tmpData);
        } else {
            http_response_code(404);
            echo json_encode(["msg" => "No data found"]);
        }
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Unauthorized"]);
    }
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(["msg" => $e->getMessage()]);
}
?>
