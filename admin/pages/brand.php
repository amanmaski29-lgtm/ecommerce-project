<div class="row">
<div class="col-md-4 p-2">
<form id="brandForm">
  <div class="mb-2">
  <select class="form-control" id="category_select">

  </select>
  </div>
  <div class="mb-2">
 <input placeholder="Enter Brands" class="form-control" id="brand_name">
  </div>
  <button class="btn btn-primary rounded-0">Create Brand</button>
</form>
</div>
<div class="col-md-8 p-2">
  <table class="table table-bordered table-hover text-center"
  id="brand_table">

  </table>
</div>
</div>

<div class="modal" id="brandModal">
  <div class="modal-dialog">
    <div class="modal-content">
  <div class="modal-body">
    <h2>Hii Admin</h2>
    <form id="updateBrandForm">
      <div class="mb-2">
        <label>Select Category</label>
       <select class="form-control"id="editCategory" >

       </select>
      </div>
      <div class="mb-2">
        <label>Enter Brand</label>
        <input class="form-control" id="editBrand">
      </div>
      <button class="btn btn-dark rounded-0" id="updateBrandBtn">Updated</button>
    </form>

  </div>
  </div>
</div>
</div>
