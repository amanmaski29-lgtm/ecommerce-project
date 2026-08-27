
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="http://localhost/aman/ecommerce/css/index.css?cache=<?php echo time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>
  <body>
  <?php
    include("header.php")
   ?>
   <div id="registerBox">
     <form id=registerForm>
       <div class="mb-2">
         <label>Enter Your Firstname</label>
         <input class="form-control myborder" placeholder="Enter Firstname"
         name="firstname"/>
       </div>
       <div class="mb-2">
         <label>Enter Your Lastname</label>
         <input class="form-control myborder" placeholder="Enter Lastname"
         name="lastname"/>
       </div>
       <div class="mb-2">
         <label>Enter Your Email</label>
         <input class="form-control myborder" placeholder="Enter Email"
         name="email"/>
       </div>
       <div class="mb-2">
         <label>Enter Your Mobile</label>
         <input class="form-control myborder" placeholder="Enter Mobile"
         name="mobile"/>
       </div>
       <div class="mb-2">
         <label>Enter Your Password</label>
         <input class="form-control myborder" placeholder="Enter Password"
         name="password"/>
       </div>
       <button class="mybtn">Register</button>
     </form>
   </div>


  <script src="http://localhost/aman/ecommerce/js/header.js?cache=<?php echo time();?>"></script>
  <script src="http://localhost/aman/ecommerce/js/authentic.js?cache=<?php echo time();?>"></script>

   </body>
  </html>
