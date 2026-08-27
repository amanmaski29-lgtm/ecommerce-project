<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../../vendor/autoload.php';
include("db.php");
$subj = $_POST['subject'];
$description = $_POST['description'];
//Create an instance; passing `true` enables exceptions
$sqlCode = "SELECT email FROM subscribers";
$response = $db->query($sqlCode);
if($response->num_rows > 0){
    while($data = $response->fetch_assoc()){
  $userEmail = $data['email'];
     $issueAt = time();
    $expirationTime = $issueAt +60*5;
    $key="dfghjk098cvbnm5678fghjjkvbnmzxcvbnmlkjhgfdsaqwertyu";
    $payload = [
      "email"=>$userEmail,
      "exp"=>$expirationTime,
      "iat"=>$issueAt
    ];
$token = JWT::encode($payload, $key, 'HS256');
    $design = '<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to Our Store</title>
  <style>
    body { font-family: , Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
    .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .hero { background: #6366f1; color: #ffffff; padding: 40px 24px; text-align: center; }
    .hero h1 { margin: 0; font-size: 28px; }
    .content { padding: 32px 24px; color: #334155; text-align: center; line-height: 1.6; }
    .coupon-box { background: #f1f5f9; border: 2px dashed #6366f1; padding: 16px; border-radius: 8px; font-size: 22px; font-weight: bold; color: #4338ca; letter-spacing: 2px; margin: 24px 0; display: inline-block; }
    .btn { background-color: #6366f1; color: #ffffff; padding: 14px 32px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block; }
    .footer { background-color: #f8fafc; text-align: center; padding: 20px; font-size: 12px; color: #94a3b8; }
  </style>
</head>
<body>
  <div class="container">
    <div class="hero">
      <h1>Welcome to the Family! 🎉</h1>
    </div>
    <div class="content">
      <p>Hi <strong>[Customer Name]</strong>,</p>
      <p>Thank you for joining us! We’re excited to have you here. To help you get started, here’s a special welcome gift for your first order:</p>

      <div class="coupon-box">
        WELCOME10
      </div>
      <img src="https://cdn.vectorstock.com/i/1000v/97/87/buy-one-get-one-free-tag-vector-23519787.jpg" style="width:150px;">

      <p style="font-size: 14px; color: #64748b;">Use this code at checkout to get <strong>10% OFF</strong> your first purchase.</p>

      <br>
      <a href="http://localhost/pooja/ecommerce/index.php" class="btn">Start Shopping Now</a>
    </div>

    <div class="footer">
    <a href="http://localhost/pooja/ecommerce/admin/api/unsubcsribeApi.php?token='.$token.'">
        Unsubscribe </a>
        <p>&copy; 2026 Your Brand Name. All rights reserved.</p>
    </div>
  </div>

</body>
</html>';
sendEmailToClint($userEmail,$subj,$description,$design);
 }
}

function sendEmailToClint($userEmail,$subj,$description,$design){
  $mail = new PHPMailer(true);
try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'malvidevi91@gmail.com';                     //SMTP username
    $mail->Password   = 'avukdrsldwyelkde';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('malvidevi91@gmail.com', 'EcommerceAiw');
    $mail->addAddress($userEmail); //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');
    //
    // //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subj;
    $mail->Body    = $design;
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}
