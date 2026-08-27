var token = localStorage.getItem("ecom_token");
$(document).ready(function () {
  fetchOrders();
})

 function fetchOrders() {
   $.ajax({
     type:"GET",
     url:"http://localhost/aman/ecommerce/admin/api/allOrderApi.php",
     data:{
       token:token
     },
     success:function (res) {
     var data = JSON.parse(res)
     // console.log(data);
     var table = document.getElementById("tableBox");
     table.innerHTML=`<tr>
       <td>Name</td>
       <td>Address</td>
       <td>Product</td>
       <td>Price</td>
       <td>Amount</td>
       <td>Status</td>
       <td>Method</td>

     </tr>`;
     for (var i = 0; i <data.length; i++) {
      // console.log(data[i]);
      var fname = data[i].fname;
      var address = data[i].address;
      var title = data[i].title;
      var price = data[i].price;
      var qnt = data[i].productqnt;
      var amount = qnt*price;
      var status = data[i].productstatus;
   var method = data[i].payment_method;
   var id = data[i].id;
   var design =`<tr>
     <td>${fname}</td>
     <td>${address}</td>
     <td>${title}</td>
     <td>${price}*${qnt} = ${price*qnt}</td>
     <td>${amount}</td>
     <td>
     <select class="form-control update_status" key="${id}">
    <option ${status=='packaging' ? 'selected' : ''}>packaging</option>
    <option ${status=='dispatched' ? 'selected' : ''}>dispatched</option>
    <option ${status=='deliverd' ? 'selected' : ''}>deliverd</option>
     </select>
     </td>
     <td>${method}</td>

   </tr>`
   table.innerHTML+=design;
     }
     $(".update_status").on("change",function () {
       var paymentid = $(this).attr("key");
       var status = $(this).val();
       $.ajax({
         type:"POST",
         url:"http://localhost/aman/ecommerce/admin/api/updateOrderApi.php",
         data:{
           token:token,
           id:paymentid,
           status:status
         },
         success:function () {
           window.alert("Status Updated")
         },
         error:function (err) {

         }
       })
     })
     }
   })
 }

 $(document).ready(function () {
   $(".filtter_status").on("change",function () {
     var status = $(this).val();
     $.ajax({
       type:"GET",
       url:"http://localhost/aman/ecommerce/admin/api/filtterorderBystatusApi.php",
       data:{
         token:token,
         status:status,
       },
       success:function (res) {
         var data = JSON.parse(res);
         var table = document.getElementById("tableBox");
         table.innerHTML=`<tr>
           <td>Name</td>
           <td>Address</td>
           <td>Product</td>
           <td>Price</td>
           <td>Amount</td>
           <td>Status</td>
           <td>Method</td>

         </tr>`;
         for (var i = 0; i <data.length; i++) {
          // console.log(data[i]);
          var fname = data[i].fname;
          var address = data[i].address;
          var title = data[i].title;
          var price = data[i].price;
          var qnt = data[i].productqnt;
          var amount = qnt*price;
          var status = data[i].productstatus;
       var method = data[i].payment_method;
       var id = data[i].id;
       var design =`<tr>
         <td>${fname}</td>
         <td>${address}</td>
         <td>${title}</td>
         <td>${price}*${qnt} = ${price*qnt}</td>
         <td>${amount}</td>
         <td>
         <select class="form-control update_status" key="${id}">
        <option ${status=='packaging' ? 'selected' : ''}>packaging</option>
        <option ${status=='dispatched' ? 'selected' : ''}>dispatched</option>
        <option ${status=='deliverd' ? 'selected' : ''}>deliverd</option>
         </select>
         </td>
         <td>${method}</td>

       </tr>`
       table.innerHTML+=design;
         }

       }
     })
   })
 })
 function downloadPdf(){

     let token = localStorage.getItem("ecom_Token");

     window.open(
         "http://localhost/aman/ecommerce/admin/api/OrderPdf.php?token="+token,
         "_blank"
     );

 }
