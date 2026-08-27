<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>

  </head>
  <body>
    <div class="p-3 bg-primary mx-auto my-5" style="width:400px;">
      <h1>Forgot password</h1>
      <form id="newpassword">
        <div class="mb-2">
          <label>Enter New Password</label>
          <input class="form-control" id='newpass'/>
        </div>
        <div class="mb-2">
          <label>Enter Confirm Password</label>
          <input class="form-control" id="conformpass"/>
        </div>
        <button class="btn btn-danger rounded-0">Change</button>
      </form>
    </div>
    <script src="http://localhost/aman/ecommerce/js/authentic.js?cache=<?php echo time(); ?>"></script>
  </body>
</html>
