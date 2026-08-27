$(document).ready(function () {
    fetchShowcase();

    fetchtrending();
    fetchProducts();
});

function fetchShowcase() {
  $.ajax({
    type:"GET",
    url:"http://localhost/pooja/ecommerce/api/fetchShowcaseApi.php",
    success:function (res) {
      var data = JSON.parse(res);
      // console.log(data);
      var box = document.getElementById("Showcase");
      $(data).map(function (index,item) {
     var title = item.title;
     var description = item.description;
     var image_name = item.image_link;
     var ul = `<div class="carousel-item ${index==0 ? 'active' : '' }">
   <img src="http://localhost/pooja/ecommerce/uploads/${image_name}"
   id="slide_pic">
   <div class="carousel-caption" id="slider_caption">
   <div>
     <h1 class="archivo-black-regular">${title}</h1>
     <p class="archivo-black-regular">${description}</p>
   </div>
   </div>
 </div>`;
  box.innerHTML+=ul;
      })
    }
  })
}




function fetchtrending() {
$.ajax({
  type:"GET",
  url:"http://localhost/pooja/ecommerce/api/fetchtrendingApi.php",
  success:function(res) {
  var data = JSON.parse(res);
  var box = document.getElementById("trending_bug");
  $(data).map(function (index,item) {
    var top_left_pic = item.top_left_pic;
    var top_left_name= item.top_left_name;

    var bottom_left_pic = item.bottom_left_pic;
    var bottom_left_name = item.bottom_left_name;

    var center_pic = item.center_pic;
    var center_name = item.center_name;

    var top_right_pic = item.top_right_pic;
    var top_right_name = item.top_right_name;

    var bottom_right_pic = item.bottom_right_pic;
    var bottom_right_name = item.bottom_right_name;

    var design = `<div class="row">
    <div class="col-md-4 p-2">
      <div id="trendingContainer" class="mb-2 mybg p-3">
        <img src="http://localhost/pooja/ecommerce/uploads/${top_left_pic}"
        id="trendingDummypic" />
       <p class="text-center fs-4">${top_left_name}</p>

      </div>

      <div id="trendingContainer" class="mb-2 mybg p-3">
        <img src="http://localhost/pooja/ecommerce/uploads/${bottom_left_pic}"
        id="trendingDummypic" />
        <p class="text-center fs-4">${bottom_left_name}</p>


      </div>
    </div>
    <div class="col-md-4 p-2" class="mb-2">
    <div id="trendingContainer" class="mb-2 mybg p-3">
      <img src="http://localhost/pooja/ecommerce/uploads/${center_pic}"
      id="trendingBigDummypic" />
      <p class="text-center fs-4">${center_name}</p>


    </div>
    </div>
    <div class="col-md-4 p-2" >
    <div id="trendingContainer" class="mb-2 mybg p-3">
      <img src="http://localhost/pooja/ecommerce/uploads/${top_right_pic}"
      id="trendingDummypic" />
      <p class="text-center fs-4">${top_right_name}</p>



      </div>

      <div id="trendingContainer" class="mb-2 mybg p-3">
        <img src="http://localhost/pooja/ecommerce/uploads/${bottom_right_pic}"
        id="trendingDummypic" />

        <p class="text-center fs-4">${bottom_right_name}</p>

      </div>

    </div>
    </div>`;
    box.innerHTML+=design;
  })
  }
})
}

var token = localStorage.getItem("ecomToken");
function fetchProducts() {
$.ajax({
  type:"GET",
  url:"http://localhost/pooja/ecommerce/api/fetchProductsApi.php",
  success:function (res) {
  // console.log(res);
  var data = JSON.parse(res);
  // console.log(data);
  var box =document.getElementById("productBox");
  $(data).map(function (index,item) {
    // console.log(item);
    var top_pic = item.top_picture;
    var brand_name = item.brand;
    var desc = item.description;
    var price = item.price;
    var title = item.title;
    var id = item.id;
    var design = `<div class="col-md-4 p-2">
      <div class="mb-2 mybg p-3">
        <img src="http://localhost/pooja/ecommerce/uploads/${top_pic}"
        style='width:100%;height:250px;'/>
        <h3 class="text-center">${title}</h3>
        <p class="text-center fs-5">Price ${price}</p>
     <div class="d-flex justify-content-between">
   <button class="mybgbtn buy_now_product_btn" key=${id}>
   <i class="fa fa-shopping-bag"></i>
   Buy Now
   </button>

   <button class="mybgbtn add_card_btn" key="${id}">
   <i class="fa fa-shopping-cart"></i>
   Add to Card
   </button>
     </div>
      </div>
     </div>`;
     box.innerHTML+=design;
  })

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

  $(".buy_now_product_btn").click(function () {
    var id = $(this).attr("key");
    window.location=`http://localhost/pooja/ecommerce/pages/productsDescription.php?id=${id}`;
  })
  }
})
}

$(document).ready(function(){
  $("#showdata").submit(function(e) {
    e.preventDefault();
    $.ajax({
      type:"POST",
      url:"http://localhost/pooja/ecommerce/api/subscribeApi.php",
    data:{
      email:$("#emailsubscribe").val()
    },
    success:function(res){
      alert("thank you");
    }
    })
  })
})
