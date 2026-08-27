
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="http://localhost/pooja/ecommerce/css/index.css?cache=<?php echo time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>
  <body>
  <?php
    include("header.php")
   ?>
   <div id="loginBox">
     <form id="loginForm">
       <div class="mb-2">
         <label>Enter Your Email</label>
         <input class="form-control myborder" placeholder="Enter Email"
         name="email"/>
       </div>
       <div class="mb-2">
         <label>Enter Your Password</label>
         <input class="form-control myborder" placeholder="Enter Password"
         name="password"/>
       </div>
       <button class="mybtn" id="loginbtn">Login</button>
       <button type="button" name="mybtn px-2" id="forgotBtn">Forgot password ?
       </button>
     </form>
   </div>



   <!-- The Modal -->
   <div class="modal" id="forgotModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title">Forgot password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Enter Your Email</label>
          <input class="form-control" id="forgotEmail"/>
        </div>
        <button class="btn btn-primary rounded-0" id="sendBtn">Send Link</button>
      </div>
    </div>
  </div>
</div>


  <script src="http://localhost/pooja/ecommerce/js/header.js?cache=<?php echo time();?>"></script>
  <script src="http://localhost/pooja/ecommerce/js/authentic.js?cache=<?php echo time();?>"></script>
  </body>
</html>
