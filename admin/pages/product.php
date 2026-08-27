<div class="container-fluid">
  <h1>Create Product</h1>
  <form id="productForm">
    <div class="row">
      <div class="col-md-6 p-2">
      <label>Enter Product Title</label>
      <input class="form-control" id="product_title"/>
      </div>
      <div class="col-md-6 p-2">
      <label>Enter Product Brand</label>
        <select class="form-control" id="selectBrand"></select>
      </div>
      <div class="col-md-6 p-2">
      <label>Enter Product Price</label>
      <input class="form-control" id="product_price"/>
      </div>
      <div class="col-md-6 p-2">
      <label>Enter Product Quantity</label>
      <input class="form-control" id="product_quantity"/>
      </div>
      <div class="col-md-6 p-2">
      <label>Enter Product Discount</label>
      <input class="form-control" id="product_discount"/>
      </div>
      <div class="col-md-12">
        <label>Enter Product Description</label>
        <textarea class="form-control" id="product_description"></textarea>

      </div>
      <div class="col-md-3 p-2">
        <div class="bg-primary p-4 text-center text-white" id="pic_container">
          <i class="fa fa-camera"></i>
          <p class="my-2">Upload front picture</p>
          <input type="file" name="front_pic" class="product_pic" />
       </div>

      </div>
      <div class="col-md-3 p-2">
        <div class="bg-primary p-4 text-center text-white" id="pic_container">
          <i class="fa fa-camera"></i>
          <p class="my-2">Upload back picture</p>
          <input type="file" name="back_pic" class="product_pic" />
       </div>

      </div>
      <div class="col-md-3 p-2">
        <div class="bg-primary p-4 text-center text-white" id="pic_container">
          <i class="fa fa-camera"></i>
          <p class="my-2">Upload top picture</p>
          <input type="file" name="top_pic" class="product_pic" />
       </div>

      </div>
      <div class="col-md-3 p-2">
        <div class="bg-primary p-4 text-center text-white" id="pic_container">
          <i class="fa fa-camera"></i>
          <p class="my-2">Upload bottom picture</p>
          <input type="file" name="bottom_pic" class="product_pic" />
        </div>
       </div>
    </div>
    <div class="progress mb-2" style="height:10px;">
   <div class="progress-bar w-50 progress-bar-striped" style="height:10px;">

   </div>
    </div>
    <button class="btn btn-dark rounded-0">Create Product</button>
  </form>

</div>
