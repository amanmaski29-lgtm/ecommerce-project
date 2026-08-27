$(document).ready(function () {
  fetchCarts();
})

var token = localStorage.getItem("ecomToken");
function fetchCarts() {
$.ajax({
  type:"POST",
  url:"http://localhost/pooja/ecommerce/api/fetchCardsApi.php",
  data:{
    token:token
  },
  success:function(res) {
    var data = JSON.parse(res);
  // console.log(data);
  var result = document.getElementById("card_result");
  $(data).map(function(index,item) {
    // console.log(item);
    var title =item.title;
    var description = item.description;
    var price = item.price;
    var img = item.front_picture;
    var brand = item.brand;
    var qnt = item.qnt;
    var productid = item.productid;
    var design = `<div class="d-flex mybg m-2 p-4" >
      <img src="http://localhost/pooja/ecommerce/uploads/${img}"
      style="width:40%;height:200px"/>
      <div style="width:60%" class="p-2 px-4">
    <p>Product ${title}</p>
    <p>Brand ${brand}</p>
    <p>Price ${price}x ${qnt} = ${price*qnt}</p>
      <p>${description}</p>
      <button class="btn mybgbtn text-white cart_buy_btn" key=${productid}>
      Buy Now</button>
      </div>
    </div>`;
  result.innerHTML+=design;
  })
  $(".cart_buy_btn").click(function () {
    var productid = $(this).attr("key");
    $("#addressModal").modal("show");
    $("#productid").val(productid);
})
},
error:function (err) {

}
})
}

$(document).ready(function () {
$("#processbtn").click(function () {
  var pid = $("#productid").val();
  var qnt = $("#qnt").val();
  var city = $("#city").val();
  var state = $("#state").val();
  var country = $("#country").val();
  var pincode = $("#pincode").val();
  window.location="http://localhost/pooja/ecommerce/payment/index.php?productid="+pid+"&qnt="+qnt+"&city="+city+"&state="+state+"&country="+country+"&pincode="+pincode+"&token="+token;
});
});
