<?php
 include "../include/navbar.php";
 include_once "../../connection.php";
?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tools</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
              <li class="breadcrumb-item active">Tools</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <section class="content">
    <div class="card">
        <div class="card pl-3 py-2 pr-5 bg-info">
          <div>
            <a class="text-left h3"><i class="fas fa-tools"></i>&nbsp;Tools</a>
            <button type="button" name="create_folder" id="create_folder" class="btn btn-info btn-sm float-right" data-toggle="modal" data-target="#folderModal">Add Album</button>
          </div>
        </div>
          <div class="table-responsive px-2" id="folder_table"></div>
      </div>
    </section>

  <div id="folderModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><span id="change_title">Create Folder</span></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <p>Enter Album Name 
            <input type="text" name="folder_name" id="folder_name" class="form-control"/></p>
          <br/>
          <input type="hidden" name="action" id="action" />
          <input type="hidden" name="old_name" id="old_name" />
          <input type="button" name="folder_button" id="folder_button" class="btn btn-info" value="Create" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

<div id="uploadModal" class="modal fade" role="dialog">
 <div class="modal-dialog">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title">Upload Image</h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body">
    <form method="post" id="upload_form" enctype='multipart/form-data'>
     <div class="card-body">
        <div class="form-group">
          <label for="Name">Name</label>
          <input type="Name" class="form-control" name= "Name" image-id="Name" required></input>
        </div>
        <div class="pt-5">
        <label for="description">Description</label>
		    <textarea type="text" name ="description" id="description" cols="57" rows= "5" maxlength="500" required></textarea>
        </div>
        <div class="pt-5">
        <label for="title">Choose Image</label>
        <div class="input-group">
          <div class="custom-file">
               <label class="custom-file-label" for="exampleInputFile"></label>
              <input type="file" class="custom-file-input" name="upload_file">
              <input name="hidden_folder_name" id="hidden_folder_name" />
          </div>
        </div>
        </div>
        <div class="py-5" >
        <input type="submit" name="upload_button" class="btn btn-info" value="Upload" />
        </div>
      </div>
      
    </form>
   </div>
   <div class="modal-footer">
   
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
   </div>
  </div>
 </div>
</div>

<div id="filelistModal" class="modal fade" role="dialog">
 <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title">Image View</h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body" id="file_list">
   </div>
   <div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
   </div>
  </div>
 </div>
</div>

<style>

div.modal-body {
    overflow-y: auto;
    overflow-x: auto;
}

</style>

<script>

  
$(document).ready(function(){
 
 load_folder_list();
 
 function load_folder_list()
 {
  var action = "fetch";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{action:action},
   success:function(data)
   {
    $('#folder_table').html(data);
   }
  });
 }
 
 $(document).on('click', '#create_folder', function(){
  $('#action').val("create");
  $('#folder_name').val('');
  $('#folder_button').val('Create');
  $('#folderModal').modal('show');
  $('#old_name').val('');
  $('#change_title').text("Create Album");
 });
  
 $(document).on('click', '#folder_button', function(){
  var folder_name = $('#folder_name').val();
  var old_name = $('#old_name').val();
  var action = $('#action').val();
  if(folder_name != '')
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{folder_name:folder_name, old_name:old_name, action:action},
    success:function(data)
    {
     $('#folderModal').modal('hide');
     load_folder_list();
     alert(data);
    }
   });
  }
  else
  {
   alert("Enter Folder Name");
  }
 });
 
 $(document).on("click", ".update", function(){
   
  var folder_name = $(this).data("name");
  $('#old_name').val(folder_name);
  $('#folder_name').val(folder_name);
  $('#action').val("change");
  $('#folderModal').modal("show");
  $('#folder_button').val('Update');
  $('#change_title').text("Change Album Name");
 });
 
 $(document).on("click", ".delete", function(){
  var folder_name = $(this).attr("id");
  var action = "delete";
  if(confirm("Are you sure you want to remove it?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{folder_name:folder_name, action:action},
    success:function(data)
    {
	alert(data);
     load_folder_list();
    }
   });
  }
 });
 
 $(document).on('click', '.upload', function(){

  var folder_name = $(this).data("name");
  var description = $(this).data("id");
  var Iname = $(this).data("image-id");



  $('#hidden_folder_name').val(folder_name);
  $('#description').val(description);
  $('#Name').val(Iname);
  $('#uploadModal').modal('show');
 });
 
 $('#upload_form').on('submit', function(){
  $.ajax({
   url:"upload.php",
   method:"POST",
   data: new FormData(this),
   contentType: false,
   cache: false,
   processData:false,
   success: function(data)
   { 
    load_folder_list();
    alert(data);
   }
  });
 });
 
 $(document).on('click', '.view_files', function(){
  var folder_name = $(this).data("name");
  var action = "fetch_files";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{action:action, folder_name:folder_name},
   success:function(data)
   {
    $('#file_list').html(data);
    $('#filelistModal').modal('show');
   }
  });
 });
 
 $(document).on('click', '.remove_file', function(){

  var path = $(this).attr("id");
  var action = "remove_file";
  if(confirm("Are you sure you want to remove this file?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{path:path, action:action},
    success:function(data)
    {
     alert(data);
     $('#filelistModal').modal('hide');
     load_folder_list();
    }
   });
  }
 });

$(document).on('blur', '.change_file_name', function(){
  var var_id = $(this).data("id");
  var new_file_name = $(this).text();
  var action = "change_file_name";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{var_id:var_id,new_file_name:new_file_name, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });

 $(document).on('blur', '.change_description', function(){
  var var_description_id = $(this).data("description_id");
  var new_description_name = $(this).text();
  var action = "change_description";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{var_description_id:var_description_id,new_description_name:new_description_name, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 
});
</script>