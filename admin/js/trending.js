var token = localStorage.getItem("ecom_token");
var trendingData = {
  top_left_pic:'',
  top_left_name:'',
  bottom_left_pic:'',
  bottom_left_name:'',
  center_pic:'',
  center_name:'',
  top_right_pic:'',
  top_right_name:'',
  bottom_right_pic:'',
  bottom_right_name:''
}

$(document).ready(function() {
  $(".trendingbtn").click(function() {
    var keyname = $(this).attr("keyname");
    var box = this.parentElement.parentElement;
    var img = box.getElementsByTagName("IMG");
    var input = document.createElement("INPUT");
    input.type="file";
    input.click();
    input.onchange = function() {
      var file = input.files[0];
      var tmpurl = URL.createObjectURL(file);
      img[0].src=tmpurl;
      var formdata = new FormData();
      formdata.append("picture",file);
      formdata.append("token",token);
      $.ajax({
        type:"POST",
        url:"http://localhost/aman/ecommerce/admin/api/uploadbrandpicApi.php",
        data:formdata,
        processData:false,
        contentType:false,
        success:function(res) {
        var obj = JSON.parse(res);
        var pic = obj.name;
        trendingData[keyname+"_pic"] = pic;
        console.log(trendingData);
        }
      })
    }
  })

  $(".trending_input").on("input",function () {
    var val = this.value;
    var keyname = $(this).attr("id");
    trendingData[keyname] = val;
    console.log(trendingData);
  })

  $("#create_trending_btn").click(function () {
    trendingData.token=token;
    $.ajax({
      type:"POST",
      url:"http://localhost/aman/ecommerce/admin/api/createTrendingApi.php",
      data:trendingData,
      success:function() {
        alert("Product Created");
         fetchTrending();

      },
      error:function (err) {
        alert("Only 3 Product allowed")
      }
    })
  })
})


$(document).ready(function() {
  fetchTrending();
})

function fetchTrending() {
  $.ajax({
    type:"GET",
    url:"http://localhost/aman/ecommerce/admin/api/fetchTrendingApi.php",
    data:{
      token:token,

    },
    success:function (res) {
      var data = JSON.parse(res);
      // console.log(data);
      var table = document.getElementById("trendingTable");
        table.innerHTML=`<tr>

          <td>top left</td>
          <td>top bottom</td>
          <td>center</td>
          <td>top right</td>
          <td>bottom right</td>
          <td>Action</td>
        </tr>`;
      $(data).map(function (index,item) {
         // console.log(item);
      var top_left_name = item.top_left_name;
      var top_left_pic = item.top_left_pic;
      var bottom_left_name = item.bottom_left_name;
      var bottom_left_pic = item.bottom_left_pic;
      var center_name = item.center_name;
      var center_pic = item.center_pic;
      var top_right_name = item.top_right_name;
      var top_right_pic = item.top_right_pic;
      var bottom_right_name = item.bottom_right_name;
      var bottom_right_pic = item.bottom_right_pic;

      var ul =  `<tr>
          <td>
          <img src="http://localhost/aman/ecommerce/uploads/${item.top_left_pic}" width="60"><br>
            ${item.top_left_name}
          </td>
           <td>
      <img src="http://localhost/aman/ecommerce/uploads/${item.bottom_left_pic}" width="60"><br>
        ${item.bottom_left_name}
          </td>
          <td>
        <img src="http://localhost/aman/ecommerce/uploads/${item.center_pic}" width="60"><br>
        ${item.center_name}
        </td>
        <td>
        <img src="http://localhost/aman/ecommerce/uploads/${item.top_right_pic}" width="60"><br>
        ${item.top_right_name}
        </td>
          <td>
      <img src="http://localhost/aman/ecommerce/uploads/${item.bottom_right_pic}" width="60"><br>
      ${item.bottom_right_name}
      </td>
      <td>
       <button class="btn btn-danger deleteBtn" key="${item.id}">Delete</button>
        </td>
        </tr>`;

          table.innerHTML+=ul;
      })


      $(".deleteBtn").click(function () {
        var showcase = $(this).attr("key");
        // alert(showcase);
        $.ajax({
          type:"POST",
          url:"http://localhost/aman/ecommerce/admin/api/deletetrendingApi.php",
          data:{
            id:showcase,
            token:token
          },
        success:function (res) {
          alert("Delete Success");
          fetchTrending();

        }, error:function (err) {
       alert("Delete Failed");
        }
        })
      })


    }
  })
}
