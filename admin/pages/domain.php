<form id="domainForm">
  <div class="rounded-circle bg-white border border-dark mx-auto mb-2"
  style="width:80px;height:80px" id="logobox"></div>
  <div class="row">
   <div class="col-md-4">
     <label>Upload Brand Image</label>
     <input type="file" class="form-control" id="brandImage"/>
   </div>
   <div class="col-md-8">
     <div class="mb-2">
       <label>Enter Brand Name</label>
       <input class="form-control" name="brand_name"/>
     </div>
     <div class="mb-2">
       <label>Enter Brand Number</label>
       <input class="form-control" name="contact_number"/>
     </div>
    </div>
   <div class="col-md-6">
     <div class="mb-2">
       <label>Enter Email</label>
       <input class="form-control" name="contact_email"/>
     </div>
   </div>
   <div class="col-md-6">
     <div class="mb-2">
       <label>Enter Contact Fax</label>
       <input class="form-control" name="fax"/>
     </div>
   </div>
   <div class="col-md-12">
    <div class="mb-2">
    <label>Enter Contact Address</label>
     <textarea class="form-control" name="address"></textarea>
    </div>
   </div>
   <div class="col-md-12">
    <div class="mb-2">
    <label>Enter Privacy and Policy</label>
     <textarea class="form-control" name="privacy_policy"></textarea>
    </div>
   </div>
   <div class="col-md-12">
    <div class="mb-2">
    <label>Enter Terms and condition</label>
  <textarea class="form-control" name="terms_condition"></textarea>
    </div>
   </div>
   <div class="col-md-12">
    <div class="mb-2">
    <label>Enter Privacy and Cookies</label>
  <textarea class="form-control" name="cookies_policy"></textarea>
    </div>
   </div>
  </div>
  <button class="btn btn-success" id="createBtn">Create</button>
  <button class="btn btn-danger d-none" id="deleteBtn" type="button">Delete</button>

</form>
