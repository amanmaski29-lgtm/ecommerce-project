$(document).ready(function () {
  $.ajax({
    type:"GET",
    url:"http://localhost/pooja/ecommerce/api/fetchCategoryApi.php",
    success:function (res) {
   var data = JSON.parse(res)
   var ul = document.getElementById("nav_header");
   $(data).map(function (index,item) {
     var id = item.id;
   // console.log(id);
   var category = item.category;
   // console.log(category);
    const design = `<li class="nav-item ">
   <a href="#" class="nav-link category_name" id="link_header" key="${id}" >
   ${category}</a>
  </li>`;
   ul.innerHTML+=design;
  })

   $(".category_name").click(function () {
     var cat_id = $(this).attr("key")
   var parent = this.parentElement;
   $(this).attr("data-bs-toggle","dropdown");
   $.ajax({
     type:"GET",
     url:"http://localhost/pooja/ecommerce/api/fetchBrandByIdApi.php",
     data:{
       cat_id:cat_id
     },
    success:function (res) {
    parent.className="dropdown";
    var obj = JSON.parse(res);
    ul = document.createElement("UL");
    ul.className="dropdown-menu";
    $(obj).map(function (index,item) {
   var brandname = item.brand;
   var brandid = item.id;
   var li = document.createElement("LI");
   li.className="brand_name_li";
   li.setAttribute("key",brandid);
   var atag = document.createElement("A");
   atag.innerHTML=brandname;
    atag.className="dropdown-item";
   li.append(atag);
   ul.append(li);
 });
 $(parent).append(ul);
     }
   })
   openProduct();
   })
    }
  })
  fetchDomain();
  checklogin();
});
function fetchDomain() {
$.ajax({
  type:"GET",
  url:"http://localhost/pooja/ecommerce/api/fetchDomainApi.php",
  success:function (res) {
    var obj = JSON.parse(res);
    // console.log(obj);
    var brandname = obj.brand_name;
    var logo = obj.brand_image;
    var mobile = obj.contact_number;
    var email = obj.contact_email;
    var fax = obj.fax;
    var cookies = obj.privacy_cookies;
    var policy = obj.privacy_policy;
    var terms = obj.terms_condition;
    var address = obj.address;
    $("#brand_logo").attr("src",`http://localhost/pooja/ecommerce/uploads/${logo}`);
    $("#brand_name").html(brandname.toUpperCase());
    $("#footer_logo").attr("src",`http://localhost/pooja/ecommerce/uploads/${logo}`);
    $("#footer_brand").html(brandname.toUpperCase());
    $("#footer_mobile").html(`mobile : ${mobile}`);
    $("#footer_email").html(`Email Id : ${email}`);
    $("#footer_fax").html(`Fax Number : ${fax}`);
    $("#footer_address").html(`${address}`);
    $("#cookiesBox").html(cookies);
    $("#termsBox").html(terms);
    $("#policyBox").html(policy);
  }
})
}

function openProduct() {
  $(".brand_name_li").click(function () {
    var id = $(this).attr("key");
    window.location="http://localhost/pooja/ecommerce/product.php?id="+id;
  });
}


function checklogin() {
var token = localStorage.getItem("ecomToken");
// alert(token);
var link = window.location.href;
if (token !=null) {
  $.ajax({
    type:"POST",
    url:"http://localhost/pooja/ecommerce/api/verifyTokenApi.php",
    data:{
      token:token
    },
    success:function (res) {
    $("#registerOption").addClass("d-none");
     $("#userOption").removeClass("d-none");
   },
   error:function (err) {
     $("#registerOption").removeClass("d-none");
      $("#userOption").addClass("d-none");
      if (link.match("login.php") == null && link.match("register.php") == null
    && link.match("index.php") == null) {
    window.location = "http://localhost/pooja/ecommerce/index.php";
      }
   }
  })
}else {
  if (link.match("login.php") == null && link.match("register.php") == null
  && link.match("index.php") == null) {
window.location = "http://localhost/pooja/ecommerce/index.php";
  }
}

}

$(document).ready(function () {
  $("#logoutBtn").click(function () {
    var check = window.confirm("are you sure ?");
    if (check) {
    localStorage.removeItem("ecomToken");
    window.location="http://localhost/pooja/ecommerce/pages/login.php";
    }
  })
})
