$(document).ready(function() {
  $(".access_link").click(function () {
    var page = $(this).attr("pagename");
  fetchDynamicUi(page);

  })
})

$(document).ready(function() {
  verifyAdmin();
  fetchDynamicUi("subscribe.php");
})

function fetchDynamicUi(page) {
  $.ajax({
    type:"GET",
    url:page,
    success:function (res) {
      var box = document.getElementById("admin_area");
    var bodypage = document.getElementById("bodypage");
    box.innerHTML=res;
    if (page=="category.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/category.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="brand.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/brand.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="product.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/product.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="showcase.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/showcase.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="domain.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/domain.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="trending.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/trending.js?cache="+ms;
    bodypage.append(script);
    }

    if(page=="orders.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/orders.js?cache="+ms;
    bodypage.append(script);
    }
    if(page=="dashboard.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/dashboard.js?cache="+ms;
    bodypage.append(script);
    }
    if(page=="subscribe.php") {
    var ms = Date.now();
    var script = document.createElement("SCRIPT");
    script.src="../js/subscribe.js?cache="+ms;
    bodypage.append(script);
    }
    }
  })
}


function verifyAdmin() {
 var token = localStorage.getItem("ecom_token");
 $.ajax({
   type:"GET",
   url:"../api/verifyAdminApi.php",
   data:{
     token:token
   },
   success:function (res) {
     console.log(res);
   },
   error:function (err) {
    window.location="http://localhost/aman/ecommerce/admin/login.php";
   }
 })
}
