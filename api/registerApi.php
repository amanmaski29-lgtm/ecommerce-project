<?php
include("db.php");
$fname = $_POST['firstname'];
$lname = $_POST['lastname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$pass = md5($_POST['password']);

$checkuser = "SELECT * FROM users WHERE email='$email'";
$userRes = $db->query($checkuser);
if ($userRes->num_rows > 0) {
  http_response_code(409);
  echo "User exists";
}else {
  $createUser = "INSERT INTO users (fname,lname,email,mobile,password)
  VALUES('$fname','$lname','$email','$mobile','$pass')";
  $db->query($createUser);
  http_response_code(200);
  echo "Registration Success";
}

 ?>
