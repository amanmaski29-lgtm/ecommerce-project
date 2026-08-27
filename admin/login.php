<?php
// echo md5("2345");
 ?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="css/login.css">
 </head>
  <body>
    <div id="loginbox" class="p-4">
      <h3>Welcome Admin</h3>
      <form id="loginForm">
        <div class="mb-2">
       <label>Enter Email</label>
       <input class="form-control" id="email"/>
        </div>
        <div class="mb-2">
       <label>Enter Password</label>
       <input class="form-control" id="pass"/>
        </div>
    <button class="btn btn-dark rounded-0">Login</button>
      </form>
    </div>
       <script src="js/login.js?cache=<?php echo time(); ?>"></script>
  </body>
</html>
