<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
include("../vendor/autoload.php");
include("db.php");
$email = $_POST['email'];

$sqlCode = "SELECT * FROM users WHERE email='$email'";
$response = $db->query($sqlCode);
if($response->num_rows > 0){
  $issueAt = time();
  $expirationTime = $issueAt +60*5;
  $key="mnbvczxcvblkjhgfasdfghmnbvcxzasdfghjmnbvcxzasdfgh";
  $payload = [
    "email"=>$email,
    "exp"=>$expirationTime,
    "iat"=>$issueAt
  ];
  $token = JWT::encode($payload, $key, 'HS256');
  $design = "<h1>if you want to forgot password click on link </h1>
  <a href =\"http://localhost/pooja/ecommerce/pages/forgot.php?auth={$token}\">click me forgot</a>
  ";
  $mail = new PHPMailer(true);
  try {                   //Enable verbose debug output
      $mail->isSMTP();                                            //Send using SMTP
      $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
      $mail->Username   = 'malvidevi91@gmail.com';                     //SMTP username
      $mail->Password   = 'avukdrsldwyelkde';                               //SMTP password
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
      $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

      //Recipients
      $mail->setFrom('malvidevi91@gmail.com', 'EcommerceAiw');
      $mail->addAddress($email); //Name is optional


      $mail->isHTML(true);                                  //Set email format to HTML
      $mail->Subject = "Forgot Password ?";
      $mail->Body    = $design;

      $mail->send();
      echo 'Message has been sent';
  } catch (Exception $e) {
      echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
  }
} else {
  http_response_code(404);
  echo "email not registered with us";
}


 ?>
