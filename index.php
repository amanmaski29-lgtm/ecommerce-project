<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="http://localhost/pooja/ecommerce/css/index.css?cache=<?php echo time(); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
  <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body>
 <?php
    include("pages/header.php")
  ?>
  <div class="container-fluid px-0">
    <div class="carousel slide" data-bs-ride="carousel"
    data-bs-interval="1000">
    <div class="carousel-inner" id="Showcase">

    </div>
    </div>
    </div>

    <div class="container-fluid my-4">
      <h1 class="display-4 text-center">Today`s Trending Products</h1>
      <div id="trending_bug" class="animate__animated animate__pulse">

      </div>
    </div>


        <div class="container-fluid my-4">
          <h1 class="display-4 text-center">Today`s Deal</h1>
          <div class="row" id="productBox">

          </div>
        </div>
    <?php
       include("pages/footer.php");
     ?>
  <script src="http://localhost/pooja/ecommerce/js/header.js?cache= <?php echo time(); ?>"></script>
  <script src="http://localhost/pooja/ecommerce/js/index.js?cache=<?php echo time();?>"></script>
  </body>
 </html>
