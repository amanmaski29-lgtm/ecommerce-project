var token = localStorage.getItem("ecom_token");
$(document).ready(function(){
  $.ajax({
    type:"GET",
    url:"../api/fetchBrandApi.php",
    data:{
      token:token
    },
    success:function (res) {
    var data = JSON.parse(res);
    var selectTag = document.getElementById("selectBrand");
    for(i=0;i<data.length;i++){
      var obj = data[i];
      var brandid = obj.id;
      var brandname = obj.brand;
      var option = document.createElement("OPTION");
      option.innerHTML=brandname;
      option.value=brandid;
     selectTag.append(option);
    }
    }
  })
});
var allimages = {


};

$(document).ready(function () {
  $(".product_pic").on("change",function () {
  // alert(1234);
  var name = $(this).attr("name");
  // alert(name);
  var file = this.files[0];
  // alert(file);
  var formdata = new FormData();
  formdata.append("picture",file);
  formdata.append("token",token);
  $.ajax({
    type:"POST",
    url:"../api/UploadbrandpicApi.php",
    data:formdata,
    processData:false,
    contentType:false,
    success:function(res) {
      var obj = JSON.parse(res);
      var picname = obj.name;
      allimages[name]=picname;
      console.log(allimages);
    }
  })
  })
})


$(document).ready(function() {
  $("#productForm").submit(function (e) {
   e.preventDefault();
   $.ajax({
     type:"POST",
     url:"../api/createProductApi.php",
     data:{
       token:token,
       title:$("#product_title").val(),
       brand:$("#selectBrand").val(),
       price:$("#product_price").val(),
       description:$("#product_description").val(),
       discount:$("#product_discount").val(),
       quantity:$("#product_quantity").val(),
       images:allimages
     },
     success:function (res) {
       console.log(res);
       Swal.fire({
  title: "Notification",
  text: "Product Created",
  icon: "success"
});
     },
     error:function (err) {
       Swal.fire({
  title: "Warning",
  text: "product already exists",
  icon: "error"
});
     }
   })
  })
})
