var token = localStorage.getItem("ecom_token");
$(document).ready(function() {
  $("#categoryform").submit(function(event) {
    event.preventDefault();
    var cat = $("#category_input").val();
    $.ajax({
      type:"POST",
      url:"../api/createCategoryApi.php",
      data:{
        token:token,
        category:cat
      },
      success:function() {
     window.alert("category created");
     fetchCategory();
   },
   error:function() {
   window.alert("something went wrong");
   }
    })
  })
  fetchCategory();
})


function fetchCategory() {
  $.ajax({
    type:"GET",
    url:"../api/fetchCategoryApi.php",
    data:{
      token:token
    },
    beforeSend:function () {
      $("#loader").removeClass("d-none");
    },
    success:function (res) {
    $("#loader").addClass("d-none");
    $("#category_table").removeClass("d-none");
    var data = JSON.parse(res);
    var table = document.getElementById("category_table");
    table.innerHTML= `
    <tr>
   <td>S/No</td>
   <td>Caregory</td>
   <td>Action</td>
   </tr>
    `;
    for(i=0;i<data.length;i++){
      var obj = data[i];
      var design =`<tr>
    <td>${i+1}</td>
    <td>${obj.category}</td>
    <td>
    <i class="fa fa-edit edit_icon" key="${obj.id}"></i>
    <i class="fa fa-trash delete_icon" key="${obj.id}"></i>
    </td>
    </tr>
    `;
   table.innerHTML+=design;
    }

    $(".delete_icon").click(function() {
     var catid = $(this).attr("key");
     var check = window.confirm("are your sure?");
     if (check==true) {
       $.ajax({
         type:"POST",
         url:"../api/deleteCategoryApi.php",
         data:{
           token:token,
           id:catid,
         },
         success:function () {
           window.alert("delete success");
           fetchCategory();
         },
         error:function () {
           window.alert("delete failed");
         }
       })
     }
    })

    $(".edit_icon").click(function() {
      $("#categoryModal").modal("show");
      var id = $(this).attr("key");
      $("#update_btn").attr("key",id);
      $.ajax({
         type:"POST",
         url:"../api/getCategoryByIdApi.php",
         data:{
           token:token,
           id:id
         },
         success:function(res) {
          var obj = JSON.parse(res);
          var cat = obj.category;
          $("#edit_category").val(cat);


         }
    })
    })
},
  error:function () {
    $("#loader").addClass("d-none");
    $("#category_table").removeClass("d-none");
  }
 })

}

$(document).ready(function() {
  $("#edit_category_form").submit(function(e) {
    e.preventDefault();
    var id = $("#update_btn").attr("key");
    $.ajax({
      type:"POST",
      url:"../api/updateCategoryApi.php",
      data:{
        token:token,
        id:id,
        category:$("#edit_category").val()
      },
      success:function () {
        fetchCategory();
        alert("category updated");
        $("#categoryModal").modal("hide");
      }, error:function (err) {
        alert("something went wrong");
      }
    })
  })
})
