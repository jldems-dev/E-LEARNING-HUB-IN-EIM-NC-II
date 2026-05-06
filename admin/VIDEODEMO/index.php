<?php
include "../include/navbar.php";
?>


  
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Learning Marterials</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
              <li class="breadcrumb-item active">Learning Marterials / Video Documentation</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <section class="content">
      <div class="card">
        <div class="card pl-3 py-2 pr-5 bg-success">
          <div>
            <a class="text-left h3"><i class="fas fa-file-video"></i>&nbsp;Video</a>
            <button type="button" name="create_folder" id="create_folder" class="btn btn-info btn-sm float-right" data-toggle="modal" data-target="#folderModal">Add Folder</button>
            </button>
            </div>
          </div>
          <div class="card-body p-0">
        </div>
          <div class="table-responsive px-2" id="folder_table"></div>
      </div>
    </section>
  </div>

  <div id="folderModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><span id="change_title">Create Folder</span></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <p>Enter Folder Name
          <input type="text" name="folder_name" id="folder_name" class="form-control" /></p>
          <br />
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
   <h4 class="modal-title">Upload Video</h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body">
    <form method="post" id="upload_form" enctype='multipart/form-data'>
     <div class="card-body">
     <label>File Format Upload: mp4, ts, mkv only</label>
        <div class="input-group mt-4">
          <div class="custom-file">
              <input type="file" class="custom-file-input" name="upload_file">
              <input type="hidden" name="hidden_folder_name" id="hidden_folder_name" />
              <label class="custom-file-label" for="exampleInputFile">Choose File</label>
          </div>
        </div>
        <div class="pt-5">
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
 <div class="modal-dialog">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title">File List</h4>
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

<div id="viewfilemodal" class="modal fade" role="dialog">
 <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title">File</h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body" id="open">
   </div>
   <div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
   </div>
  </div>
 </div>
</div>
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
  $('#change_title').text("Create Folder");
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
   alert("Error");
  }
 });
 
 $(document).on("click", ".update", function(){
  var folder_name = $(this).data("name");
  $('#old_name').val(folder_name);
  $('#folder_name').val(folder_name);
  $('#action').val("change");
  $('#folderModal').modal("show");
  $('#folder_button').val('Update');
  $('#change_title').text("Change Folder Name");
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
     load_folder_list();
     alert(data);
    }
   });
  }
 });
 
 $(document).on('click', '.upload', function(){
  var folder_name = $(this).data("name");
  $('#hidden_folder_name').val(folder_name);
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

$(document).on('click', '.open_file', function(){
  var path = $(this).attr("id");
  var action = "open";
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{path:path,action:action},
    success:function(data)
    {
     $('#open').html(data);
     $('#viewfilemodal').modal('show');
    }
   });
 });


$(document).on('blur', '.change_file_name', function(){
  var var_id = $(this).data("id");
  var old_file_name = $(this).data("file_name");
  var new_file_name = $(this).text();
  var action = "change_file_name";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{var_id:var_id, new_file_name:new_file_name, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
});
</script>