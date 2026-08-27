<?php
include("db.php");
$email = $_POST['email'];
$checkEmail = "SELECT *FROM subscribers WHERE email='$email'";
$emailRes = $db->query($checkEmail);
if($emailRes->num_rows > 0){
  http_response_code(409);
  echo "already subscribed";
} else {
  $newSubscriber = "INSERT INTO subscribers (email) VALUES ('$email')";
  $db->query($newSubscriber);
  http_response_code(200);
  echo "thank you";
}
 ?>
