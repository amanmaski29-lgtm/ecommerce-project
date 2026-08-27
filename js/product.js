$(document).ready(function() {
fetchProducts();
});
 var token = localStorage.getItem("ecomToken");
function fetchProducts() {
  var link = window.location.href;
  var brandid = link.split("id=")[1];
  $.ajax({
    type:"GET",
    url:"http://localhost/pooja/ecommerce/api/fetchAllProductByBrandApi.php",
    data:{
      brandid:brandid
    },
    success:function (res) {
      var data = JSON.parse(res);
      var box = document.getElementById("productContainer");
      for (var i = 0; i <data.length; i++) {
      var link = data[i].front_picture;
      var link1 = data[i].back_picture;
     var link2 = data[i].top_picture;
     var link3 = data[i].bottom_picture;
      // console.log(data[i]);
      var title = data[i].title;
      var price = data[i].price;
      var brand = data[i].brand;
      var discount = data[i].discount;
      var id = data[i].id;
      var discountAmt = Number(price)-Number(discount);
      var design = `<div class='col-md-3'>
        <div class="card myborder">
        <div class="card-body">
        <img class="w-100" style="height:200px;" src="http://localhost/pooja/ecommerce/uploads/${link}"/>
        <div>
        <h3>${title} ${brand}</h3>
        <p class="d-flex justify-content-between">
       <span>
         <i class="fa fa-rupee"></i>
         ${price}
         <sup>
         <del>
         <i class="fa fa-rupee"></i>
         ${discount}
         </del>
         </sup>
       </span>
       <span>
      <i class="fa fa-rupee"></i>${discountAmt}
       </span>
         </p>
         <div class="d-flex justify-content-between">
       <button class="mybtn px-2 buy_btn_product" key="${id}">
       <i class="fa fa-shopping-bag"></i>
       Buy Now
       </button>
       <button class="mybtn px-2 add_card_btn" key="${id}">
       <i class="fa fa-shopping-cart "></i>
       Add To Cart
       </button>
         </div>
        </div>
        </div>
        </div>


      </div>

      <div class='col-md-3'>
        <div class="card myborder">
        <div class="card-body">
        <img class="w-100" style="height:200px;"
        src="http://localhost/pooja/ecommerce/uploads/${link1}"/>
        <div>
        <h3>${title} ${brand}</h3>
        <p class="d-flex justify-content-between">
       <span>
         <i class="fa fa-rupee"></i>
         ${price}
         <sup>
         <del>
         <i class="fa fa-rupee"></i>
         ${discount}
         </del>
         </sup>
       </span>
       <span>
      <i class="fa fa-rupee"></i>${discountAmt}
       </span>
         </p>
         <div class="d-flex justify-content-between">
       <button class="mybtn px-2 buy_btn_product" key="${id}">
       <i class="fa fa-shopping-bag"></i>
       Buy Now
       </button>
       <button class="mybtn px-2 add_card_btn" key="${id}">
       <i class="fa fa-shopping-cart"></i>
       Add To Cart
       </button>
         </div>
        </div>
        </div>
        </div>


      </div>

      <div class='col-md-3'>
        <div class="card myborder">
        <div class="card-body">
        <img class="w-100" style="height:200px;"
        src="http://localhost/pooja/ecommerce/uploads/${link2}"/>
        <div>
        <h3>${title} ${brand}</h3>
        <p class="d-flex justify-content-between">
       <span>
         <i class="fa fa-rupee"></i>
         ${price}
         <sup>
         <del>
         <i class="fa fa-rupee"></i>
         ${discount}
         </del>
         </sup>
       </span>
       <span>
      <i class="fa fa-rupee"></i>${discountAmt}
       </span>
         </p>
         <div class="d-flex justify-content-between">
       <button class="mybtn px-2 buy_btn_product" key="${id}">
       <i class="fa fa-shopping-bag"></i>
       Buy Now
       </button>
       <button class="mybtn px-2 add_card_btn" key="${id}">
       <i class="fa fa-shopping-cart"></i>
       Add To Cart
       </button>
         </div>
        </div>
        </div>
        </div>


      </div>

      <div class='col-md-3'>
        <div class="card myborder">
        <div class="card-body">
        <img class="w-100" style="height:200px;"
        src="http://localhost/pooja/ecommerce/uploads/${link3}"/>
        <div>
        <h3>${title} ${brand}</h3>
        <p class="d-flex justify-content-between">
       <span>
         <i class="fa fa-rupee"></i>
         ${price}
         <sup>
         <del>
         <i class="fa fa-rupee"></i>
         ${discount}
         </del>
         </sup>
       </span>
       <span>
      <i class="fa fa-rupee"></i>${discountAmt}
       </span>
         </p>
         <div class="d-flex justify-content-between">
       <button class="mybtn px-2 buy_btn_product" key="${id}">
       <i class="fa fa-shopping-bag"></i>
       Buy Now
       </button>
       <button class="mybtn px-2 add_card_btn" key="${id}">
       <i class="fa fa-shopping-cart"></i>
       Add To Cart
       </button>
         </div>
        </div>
        </div>
        </div>


      </div>`;
      box.innerHTML+=design;
      }
      $(".add_card_btn").click(function () {
        var id = $(this).attr("key");
        $.ajax({
          type:"POST",
          url:"http://localhost/pooja/ecommerce/api/addtoCardApi.php",
          data:{
            token:token,
            productid:id
          },
          success:function (res) {
            // console.log(res);
            window.alert("Product Added");
          },
          error:function (err) {
            if (err.status==401) {
           window.location="http://localhost/pooja/ecommerce/pages/login.php";
            }
          }
        })
      })

      $(".buy_btn_product").click(function () {
        var productid = $(this).attr("key");
        window.location="http://localhost/pooja/ecommerce/pages/productsDescription.php?id="+productid;
      })
    }
  });
}
