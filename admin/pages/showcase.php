<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <div class="container-fluid">
      <form id="showcseForm" >
        <div class="mb-2">
          <label>Update Image</label>
          <input type="file" class="form-control" id="image"/>
        </div>
        <div class="mb-2">
          <label>Enter Title</label>
          <input class="form-control" id="showcaseTitle"/>
        </div>
        <div class="mb-2">
          <label>Enter Massage</label>
          <textarea class="form-control" id="showcaseDescription"></textarea>
        </div>
        <button class="btn btn-success">Create Showcase</button>
      </form>

      <div class="my-2">
   <table class="table table-bordered text-center" id="showcaseTable">
     <tr>
       <td>Image</td>
       <td>Title</td>
       <td>description</td>
       <td>Action</td>
     </tr>
   </table>
      </div>
    </div>

  </body>
</html>
