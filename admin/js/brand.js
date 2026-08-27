var token = localStorage.getItem("ecom_token");

$(document).ready(function() {
  fetchAllCategory();
  fetchBrands();
});

function fetchAllCategory() {
  $.ajax({
    type:"GET",
    url:"../api/fetchCategoryApi.php",
    data:{
      token:token
    },
    success:function (res) {

      // console.log(res);
      var data = JSON.parse(res);
      var category_box = document.getElementById("category_select");
      var editSelect = document.getElementById("editCategory");
      for(i=0;i<data.length;i++){
        var obj = data[i];
        var catid =obj.id;
        var category =obj.category;
        var option = document.createElement("OPTION");
        option.innerHTML=category;
        category_box.append(option);
        option.value=catid;

        var editoption = document.createElement("OPTION");
        editoption.innerHTML=category;
        editSelect.append(editoption);
        editoption.value=catid;
      }
    }
  })
}


$(document).ready(function() {
  $("#brandForm").submit(function (event) {
    event.preventDefault();
    $.ajax({
      type:"POST",
      url:"../api/createBrandApi.php",
      data:{
        token:token,
        catid:$("#category_select").val(),
        brand:$("#brand_name").val()
      },
      success:function(res) {
        alert("brand created");
        fetchBrands();
      },
      error:function (err) {
        console.log(err);
      }
    })
  })
});

function fetchBrands() {
$.ajax({
  type:"GET",
  url:"../api/fetchBrandApi.php",
  data:{
    token:token
  },
  success:function (res) {
    var data = JSON.parse(res);
    var table = document.getElementById("brand_table");
    table.innerHTML=`<tr>
      <td>S/No</td>
      <td>Brand</td>
      <td>Category</td>
      <td>Action</td>
    </tr>`;
    for(i=0;i<data.length;i++){
      var brand = data[i];
      var brandname = brand.brand;
      var category = brand.category;
      var id = brand.id;
     var design =`<tr>
       <td>${i+1}</td>
       <td>${brandname}</td>
       <td>${category}</td>
       <td>
   <i class="fa fa-edit edit_icon"  key="${id}"></i>
   <i class="fa fa-trash delete_icon" key="${id}"></i>

       </td>
     </tr>`;
     table.innerHTML+=design;
    }

    $(".delete_icon").click(function() {
      var id = $(this).attr("key");
      $.ajax({
        type:"POST",
        url:"../api/deleteBrandApi.php",
        data:{
          brandid:id,
          token:token
        },
        success:function () {
          var check = window.confirm("are you show ?");
          if (check==true) {
            fetchBrands();
          }

        }
      })
    })

    $(".edit_icon").click(function() {
      var id = $(this).attr("key");
      $.ajax({
        type:"GET",
        url:"../api/fetchbrandByIdApi.php",
        data:{
          token:token,
          brand_id:id
        },
        success:function (res) {
          $("#updateBrandBtn").attr("key",id);
          var obj = JSON.parse(res);
          // console.log(obj);
          var brandid = obj.id;
          // console.log(brandid);
          var cat_id = obj.cat_id;
          // console.log(cat_id);
          var brand_name = obj.brand;
          // console.log(brand_name);
          var category_name = obj.category;
          // console.log(category_name);
          // alert(category_name);
          $("#brandModal").modal("show");
          $("#editBrand").val(brand_name);
          var selectTag = document.getElementById("editCategory");
          var alloption = selectTag.getElementsByTagName("OPTION");
          for(i=0;i<alloption.length;i++){
            if(alloption[i].value==cat_id) {
              alloption[i].setAttribute("selected","selected");
            }else {
              alloption[i].removeAttribute("selected");
            }
          }
        }
      })
    })
  }
})
}

$(document).ready(function () {
  $("#updateBrandForm").submit(function (e) {
    e.preventDefault();
    var id = $("#updateBrandBtn").attr("key");
    $.ajax({
      type:"POST",
      url:"../api/updateBrandApi.php",
      data:{
        token:token,
        id:id,
        catid:$("#editCategory").val(),
        brand:$("#editBrand").val()
      },
      success:function () {
      window.alert("update success");
      window.location="adminlayout.php";
    },
    error:function () {
      window.alert("update failed")
    }
    })
  })
})
