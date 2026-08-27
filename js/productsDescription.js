$(document).ready(function () {
  fetchproductDescription();
});
var token = localStorage.getItem("ecomToken");
function fetchproductDescription() {
var link = window.location.href;
// alert(link)
var linkArray = link.split("id=");
// console.log(linkArray);
var id = linkArray[1];
$.ajax({
  type:"GET",
  url:"http://localhost/pooja/ecommerce/api/productsDescriptionApi.php",
  data:{
    token:token,
    id:id
  },
  success:function (res) {
  var data = JSON.parse(res);
  // console.log(data);
 var top_pic = data.top_picture;
 var bottom_pic = data.bottom_picture;
 var back_pic = data.back_picture;
 var front_pic = data.front_picture;
 var title = data.title;
 var description = data.description;
 var price = data.price;
 var qnt = data.qty;
 var category = data.category;
 var brand = data.brand;
 var id = data.id;
  var design = `<div class="row">
   <div class="col-md-7 d-flex p-3">
  <div style="width:100px">
    <div class="border border-dark mb-5" style="width:80px;height:80px;">
   <img src="http://localhost/pooja/ecommerce/uploads/${top_pic}"
   style="width:100%;height:100%;" class="small_pic">
    </div>
    <div class="border border-dark mb-5" style="width:80px;height:80px;">
   <img src="http://localhost/pooja/ecommerce/uploads/${bottom_pic}"
   style="width:100%;height:100%;" class="small_pic"/>
    </div>
    <div class="border border-dark mb-5" style="width:80px;height:80px;">
   <img src="http://localhost/pooja/ecommerce/uploads/${back_pic}"
   style="width:100%;height:100%;" class="small_pic"/>
    </div>
    <div class="border border-dark mb-4" style="width:80px;height:80px;">
   <img src="http://localhost/pooja/ecommerce/uploads/${front_pic}"
   style="width:100%;height:100%;" class="small_pic"/>
    </div>
  </div>
  <div class="flex-fill h-100 d-flex align-items-center">
    <img src="http://localhost/pooja/ecommerce/uploads/${front_pic}"
    style="width:100%;height:400px" id="bigPic" />
  </div>
   </div>

   <div class="col-md-5">
  <h1>Nokia 1110</h1>
  <p class="p-0 m-0"><span>${brand}</span><span>${category}</span></p>
  <p class="p-0 m-0">
 <i class="fa fa-rupee"></i>${price}
  </p>
  <p class="p-0 m-0 text-danger">${qnt} Product left</p>
  ${description}
  <p class="p-0 m-0">Select payment Method</p>
  <input type="radio" name="payment" class="payment_method" value="online"/> Online
  <input type="radio" name="payment" class="payment_method" value="cod"/> COD
  <br/>
  <button class="mybtn" id="buy_now_btn" key=${id}>Buy</button>
   </div>

 </div>`;
 $("#product_desc_result").html(design);

 // buy now coding start
 $("#buy_now_btn").click(function() {
var method="";
$(".payment_method").each(function (index,item) {
if (item.checked) {
 method = item.value;
}
});
if (method!="") {
$("#addressModal").modal("show");
if (method=="online") {
$("#nextBtn").click(function () {
  var city = $("#product_city").val();
  var state = $("#product_state").val();
  var country = $("#product_country").val();
  var pincode = $("#product_pincode").val();
  var qnt = $("#product_qnt").val();
  window.location=`http://localhost/pooja/ecommerce/payment/index.php?token=${token}&productid=${id}&city=${city}&state=${state}&country=${country}&pincode=${pincode}&qnt=${qnt}`;
});
}else {
$("#nextBtn").click(function () {
  var city = $("#product_city").val();
  var state = $("#product_state").val();
  var country = $("#product_country").val();
  var pincode = $("#product_pincode").val();
  var qnt = $("#product_qnt").val();
  // ajax
  $.ajax({
    type:"GET",
    url:"http://localhost/pooja/ecommerce/api/codpaymentApi.php",
    data:{
      city:city,
      state:state,
      country:country,
      pincode:pincode,
      token:token,
      qnt:qnt,
      productid:id
    },
    success:function () {
      window.alert("product purchased");
      window.location="http://localhost/pooja/ecommerce/pages/productsDescription.php";
    },
    error:function () {
      window.alert("somethin went wrong");
    }
  })
})

}

}else {
  alert("Select payment method first");
}
 })

 $(".small_pic").click(function () {
   var source = $(this).attr("src");
   $("#bigPic").attr("src",source);
   $("#bigPic").addClass("animate__animated animate__zoomIn");
   setTimeout(function () {
     $("#bigPic").removeClass("animate__animated animate__zoomIn");
   },1000);
 })
},
error:function () {

}
})
}
