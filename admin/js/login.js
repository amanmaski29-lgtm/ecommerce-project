$(document).ready(function () {
  $("#loginForm").submit(function(e) {
    e.preventDefault();
    var email = $("#email").val();
    var pass = $("#pass").val();
    $.ajax({
      type:"POST",
      url:"api/adminloginApi.php",
      data:{
        email:email,
        password:pass
      },
      success:function(res){
        var obj = JSON.parse(res);
        var token = obj.token;
        localStorage.setItem("ecom_token",token);
        // window.alert("login Success");
        window.location="pages/adminlayout.php";
      },
      error:function(err) {
     var obj = JSON.parse(err.responseText);
     var msg = obj.msg;
     window.alert(msg);
      }

    })
  })
});
