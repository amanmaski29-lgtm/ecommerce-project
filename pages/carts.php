<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="http://localhost/aman/ecommerce/css/index.css?cache=<?php echo time(); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <link
       rel="stylesheet"
       href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
     />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
<body>
 <?php
    include("header.php")
  ?>
  <div class="container-fluid" id="card_result">

  </div>

    <?php
       include("footer.php");
     ?>


    <div class="modal" id="addressModal">
      <div class="modal-dialog">
      <div class="modal-content">
      <div class="modal-header">
        <h2>Enter Delivery Details</h2>
        </div>
        <div class="modal-body">
    <div class="mb-2">
     <label>Enter City</label>
     <input class="form-control" id="city">
    </div>
    <div class="mb-2">
     <label>Enter State</label>
     <input class="form-control" id="state">
    </div>
    <div class="mb-2">
     <label>Enter Country</label>
     <input class="form-control" id="country">
    </div>
    <div class="mb-2">
     <label>Enter Pincode</label>
     <input class="form-control" id="pincode">
    </div>
    <div class="mb-2">
     <label>Enter Qunintity</label>
     <input class="form-control" id="qnt">
    </div>
    <div class="mb-2">
   <input type="hidden" id="productid">
    </div>
    <button class="btn btn-dark" id="processbtn">Procced</button>
      </div>



      </div>


      </div>

    </div>
  <script src="http://localhost/aman/ecommerce/js/header.js?cache= <?php echo time(); ?>"></script>
  <script src="http://localhost/aman/ecommerce/js/carts.js?cache=<?php echo time();?>"></script>
  </body>
 </html>
