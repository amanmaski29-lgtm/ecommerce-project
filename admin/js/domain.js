var token = localStorage.getItem("ecom_token");
var id;
$(document).ready(function() {
  var picture;
  $("#brandImage").on("change",function() {
    var file = this.files[0];
    var formdata = new FormData();
    formdata.append("picture",file);
    formdata.append("token",token);
    var link = URL.createObjectURL(file);
    // alert(link);
    $("#logobox").css({
      backgroundImage:`url(${link})`,
      backgroundSize:"cover"
    })
    $.ajax({
      type:"POST",
      url:"http://localhost/aman/ecommerce/admin/api/uploadbrandpicApi.php",
      data:formdata,
      processData:false,
      contentType:false,
      success:function (res) {
      var obj = JSON.parse(res)
      // console.log(obj);
      picture = obj.name;
      }
    })
  })

  $("#domainForm").submit(function (e) {
    e.preventDefault();
    var formdata = new FormData(this);
    formdata.append("token",token);
    formdata.append("brand_logo",picture);
    console.log(formdata.get("brand_logo"));
    $.ajax({
      type:"POST",
      url:"http://localhost/aman/ecommerce/admin/api/createDomainApi.php",
      data:formdata,
      processData:false,
      contentType:false,
      success:function (res) {
        window.alert("Domain created");
      },
      error:function (err) {
        window.alert(err.responseText);
      }
    })

  })
});
$(document).ready(function() {
fetchDomain();
});

function fetchDomain() {
$.ajax({
  type:"GET",
  url:"http://localhost/aman/ecommerce/admin/api/fetchDomainApi.php",
  data:{
    token:token
  },
  success:function (res) {
    var obj = JSON.parse(res);
    // console.log(obj);
    var img = obj.brand_image;
    var name = obj.brand_name;
    var mobile = obj.contact_number;
    var email = obj.contact_email;
    var fax = obj.fax;
    var cookies = obj.privacy_cookies;
    var policy = obj.privacy_policy;
    var terms = obj.terms_condition;
    var address = obj.address;
   id = obj.id;

    $("[name=brand_name]").val(name);
    $("[name=brand_name]").attr("disabled","disabled");

    $("[name=contact_number]").val(mobile);
    $("[name=contact_number]").attr("disabled","disabled");

    $("[name=contact_email]").val(email);
    $("[name=contact_email]").attr("disabled","disabled");

    $("[name=fax]").val(fax);
    $("[name=fax]").attr("disabled","disabled");

    $("[name=address]").val(address);
    $("[name=address]").attr("disabled","disabled");

    $("[name=privacy_policy]").val(policy);
    $("[name=privacy_policy]").attr("disabled","disabled");

    $("[name=terms_condition]").val(terms);
    $("[name=terms_condition]").attr("disabled","disabled");

    $("[name=cookies_policy]").val(cookies);
    $("[name=cookies_policy]").attr("disabled","disabled");

   $("#createBtn").addClass("d-none");
   $("#deleteBtn").removeClass("d-none");

   $("#logobox").css({
     backgroundImage:`url(http://localhost/aman/ecommerce/uploads/${img})`,
     backgroundSize:"cover"
   });
},
error:function (err) {

}
})
}

$("#deleteBtn").click(function() {
 var check = window.confirm("are your sure?");
 if (check==true) {
   $.ajax({
     type:"POST",
     url:"http://localhost/aman/ecommerce/admin/api/deleteDomainApi.php",
     data:{
       token:token,
       id:id,
     },
     success:function () {
       window.alert("delete success");

     },
     error:function () {
       window.alert("delete failed");
     }
   })
 }
})
