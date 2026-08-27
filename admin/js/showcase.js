 var token = localStorage.getItem("ecom_token");
var picname="";
$(document).ready(function () {
  $("#image").on("change",function() {
    var file = this.files[0];
    var formdata = new FormData();
    formdata.append("picture",file);
    formdata.append("token",token);
    $.ajax({
      type:"POST",
      url:"http://localhost/aman/ecommerce/admin/api/uploadbrandpicApi.php",
      data:formdata,
      processData:false,
      contentType:false,
      success:function (res) {
        // console.log(res);
        var obj = JSON.parse(res);
        // console.log(obj);
        picname = obj.name;
      }
    })
  })

  $("#showcseForm").submit(function (event) {
   event.preventDefault();
   $.ajax({
     type:"POST",
     url:"http://localhost/aman/ecommerce/admin/api/createShowcaseApi.php",
     data:{
       token:token,
       image:picname,
       title:$("#showcaseTitle").val(),
       description:$("#showcaseDescription").val(),
     },
     success:function(res) {
       alert("Showcase Created");
     },
     error:function (err) {
       alert("Only allowed 3 showcase");
     }
   })
  })
})


$(document).ready(function () {
    fetchShowcase();
});

function fetchShowcase() {
  $.ajax({
    type:"GET",
    url:"http://localhost/aman/ecommerce/api/fetchShowcaseApi.php",
    success:function (res) {
      var data = JSON.parse(res);
      // console.log(data);
      var box = document.getElementById("showcaseTable");
      $(data).map(function (index,item) {
     var title = item.title;
     var description = item.description;
     var image_name = item.image_link;
     var ul = `<tr>
  <td>
<img src="http://localhost/aman/ecommerce/uploads/${image_name}"
style="width:80px;height:80px;border-radius:50%"/>
  </td>
   <td>${title}</td>
    <td>${description}</td>
    <td>
   <button class="btn btn-danger delete_btn" key="${item.id}">Delete</button>
    </td>
     </tr>`;
    box.innerHTML+=ul;
      })


      $(".delete_btn").click(function () {
        var showcase = $(this).attr("key");
        // alert(showcase);
        $.ajax({
          type:"POST",
          url:"http://localhost/aman/ecommerce/admin/api/deleteShowcaseApi.php",
          data:{
            id:showcase,
            token:token
          },
        success:function (res) {
          alert("Delete Success");
        }, error:function (err) {
       alert("Delete Failed");
        }
        })
      })
    }
  })
}
