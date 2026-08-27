<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="../css/adminlayout.css?cache=<?php echo time(); ?>">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>
  <body id="bodypage">
    <div class="container-fluid-0">
      <div id="left">
        <div class="text-white text-center py-2">
     <i class="fa fa-user-circle"></i>
      <h3>Hi Admin</h3>
         </div>
    <ul class="nav">
    <li class="nav-item access_link" pagename="category.php">
      <a href="#" class="nav-link text-white">Create Category</a>
    </li>
    <li class="nav-item access_link" pagename="brand.php">
   <a href="#" class="nav-link text-white">Create Brand</a>
    </li>
    <li class="nav-item access_link" pagename="product.php">
   <a href="#" class="nav-link text-white">Create Product</a>
    </li>
    <li class="nav-item access_link" pagename="showcase.php">
   <a href="#" class="nav-link text-white">Create Showcase</a>
    </li>
    <li class="nav-item access_link" pagename="domain.php">
   <a href="#" class="nav-link text-white">Setup Domain</a>
    </li>
    <li class="nav-item access_link" pagename="trending.php">
   <a href="#" class="nav-link text-white">Setup Trending</a>
    </li>
    <li class="nav-item access_link" pagename="orders.php">
   <a href="#" class="nav-link text-white">All Orders</a>
    </li>
    
    <li class="nav-item access_link" pagename="suscribe.php">
   <a href="#" class="nav-link text-white">subscribers</a>
    </li>
       </ul>
      </div>
        <div id="right">
          <div id="header" class="d-flex justify-content-between px-2 align-items-center">
      <button class="btn btn-light">
      <i class="fa fa-bars"></i>
      </button>
      <button class="btn btn-light">
      <i class="fa fa-sign-out"></i>
      </button>
          </div>
          <div id="admin_area" class="p-5 bg-white"></div>


        </div>

    </div>

  <script src="../js/adminlayout.js?cache=<?php echo time();?>"></script>

  </body>
</html>
