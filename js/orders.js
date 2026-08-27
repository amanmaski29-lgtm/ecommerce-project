$(document).ready(function () {
  fetchOrderproduct();
})
var token = localStorage.getItem("ecomToken");
function fetchOrderproduct() {
$.ajax({
  type:"GET",
  url:"http://localhost/pooja/ecommerce/api/fetchOrderApi.php",
  data:{
    token:token
  },
  success:function (res) {
  var dataObj = JSON.parse(res);
  // console.log(data);
  var table = document.getElementById("orderCard");
  for (i=0;i<dataObj.length;i++) {
  var brandName = dataObj[i].brand;
  var pic = dataObj[i].front_picture;
  var method = dataObj[i].payment_method;
  var qnt = dataObj[i].productqnt;
  var status = dataObj[i].productstatus;
  var title = dataObj[i].title;
  var rows = `<div class="d-flex mybg m-2 p-4" >
    <img src="http://localhost/pooja/ecommerce/uploads/${pic}"
    style="width:40%;height:200px"/>
    <div style="width:60%" class="p-2 px-4">
    <h4>${title}</h4>
  <p>${brandName}</p>
  <p> ${method}</p>
  <p>${qnt}</p>
  <p> ${status}</p>
    </div>
  </div>`;
  table.innerHTML+=rows;
  }
  }
})
}
