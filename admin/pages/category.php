<div class="row">

<div class="col-md-6">
  <div class="bg-danger p-3 text-white">
<form  id="categoryform">
  <div class="mb-2">
<label>Enter Category</label>
<input class="form-control" id="category_input">
  </div>
  <button class="btn btn-primary rounded-0">Create</button>
</form>

  </div>
</div>

<div class="col-md-6">
  <div class="d-none" id="loader">
    <center>
   <span class="loader"></span>
 </center>
  </div>
  <table class="table table-bordered table-hover text-center table-primary"
  id="category_table">

  </table>

</div>
</div>

<div class="modal" id="categoryModal">
<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-body">
      <form id="edit_category_form">
       <label>Enter Category</label>
       <input class="form-control mb-2" id="edit_category">
       <button class="btn btn-danger rounded-0" id="update_btn">Update</button>
      </form>

    </div>

  </div>

</div>

</div>
