$(document).ready(function(){
  fetchDashboard();
});
var token = localStorage.getItem("ecom_Token");
function fetchDashboard() {
  $.ajax({
    type:"GET",
    url:"http://localhost/aman/ecommerce/admin/api/dashboardApi.php",
    data:{
      token:token
    },
    success:function(res) {
      var obj = JSON.parse(res);
      var total_user = obj.uesr;
      var income = obj.total_income;
      var cod_payment = obj.cod_payment;
      var monthly_incom = obj.monthly_incom;
      $("#total_user").html(total_user);
      $("#total_payment").html(income);
      $("#cod_payment").html(cod_payment);
      $("#m_incom").html(monthly_incom);

    }
  })
}
