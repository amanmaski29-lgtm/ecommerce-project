$(document).ready(function() {
  $("#registerForm").submit(function(e) {
    e.preventDefault();
    var form = e.target;
    var formdata = new FormData(form);
    $.ajax({
      type:"POST",
      url:"http://localhost/pooja/ecommerce/api/registerApi.php",
      data:formdata,
      processData:false,
      contentType:false,
      success:function (res) {
        Swal.fire({
     title: "Notification",
     text: "Registration Success",
    icon: "success"
    });
    setTimeout(function () {
      window.location="http://localhost/pooja/ecommerce/pages/login.php"
    },2000);
      },
      error:function(err) {
        Swal.fire({
     title: "Notification",
     text: "User exists try other Email",
    icon: "error"
    });
      }
    })
  })
});

$(document).ready(function() {
  $("#loginForm").submit(function(event) {
    event.preventDefault();
    var form = event.target;
    const formdata = new FormData(form);
    $.ajax({
      type:"POST",
      url:"http://localhost/pooja/ecommerce/api/loginApi.php",
      data:formdata,
      prosessData:false,
      contentType:false,
      beforeSend:function () {
        $("#loginbtn").html("proccessing");
        $("#loginbtn").attr("disabled","disabled");
      },
      success:function (res) {
        $("#loginbtn").html("Login");
        $("#loginbtn").removeAttr("disabled");
       var obj = JSON.parse(res);
       // console.log(obj);
       localStorage.setItem("ecomToken",obj.token);
       Swal.fire({
    title: "Notification",
    text: "Login Success",
    icon: "success"
});
window.location="http://localhost/pooja/ecommerce/index.php";

     },
     error:function (err) {
     var obj = JSON.parse(err.responseText);
     var msg = obj.msg;
     $("#loginbtn").html("Login");
     $("#loginbtn").removeAttr("disabled");
     Swal.fire({
  title: "Notification",
  text: "Login Failed "+msg,
  icon: "error"
 });
   }
    })
  })
});

$(document).ready(function() {
  $("#forgotBtn").click(function() {
  $("#forgotModal").modal("show");
});
});

$(document).ready(function(){
  $("#sendBtn").click(function () {
    $.ajax({
      type:"POST",
      url:"http://localhost/pooja/ecommerce/api/generateForgotLinkApi.php",
    beforeSend:function(){
      $("#sendBtn").html("please wait!!");
      $("#sendBtn").attr("disabled","disabled");
    },
      data:{
        email:$("#forgotEmail").val()
      },
      success:function(res) {
              $("#sendBtn").html("send success");
          $("#sendBtn").removeAttr("disabled");
        window.alert("we have sent email to your email please check and follow")
      },
      error:function(){
        window.alert("user not found");
      }
    })
  })


});

$(document).ready(function(){
  $("#newpassword").submit(function(e){
    e.preventDefault();
    var link = window.location.href;
    var show = link.split("auth=");
    var token= show[1];
    $.ajax({
      type:"POST",
      url:"http://localhost/pooja/ecommerce/api/createNewpasswordApi.php",
      data:{
        token:token,
        newpassword:$("#newpass").val(),
        cnfpassword:$("#conformpass").val()
      },
      success:function(res){
        console.log(res);
      }
    })
  })
})
