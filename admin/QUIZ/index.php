<?php
include "../include/navbar.php";
?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Quiz or Mock Quiz</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
              <li class="breadcrumb-item active">Quiz or Mock Quiz</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="card" >
        <div class="card pl-3 py-2 pr-5 bg-warning"w>
          <div>
            <a class="text-left h3"><i class="fas fa-question-circle"></i>&nbsp;Quiz</a>
            <button type="button" name="create_folder" id="create_folder" class="btn btn-info btn-sm float-right" data-toggle="modal" data-target="#QuizModal">Add Quiz</button>
            </div>
        </div>
          <div class="table-responsive px-2" id="folder_table"></div>
      </div>
    </section>

  <div id="QuizModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><span id="change_title">Add Quiz</span></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <p>Enter Quiz Name
          <input type="text" name="quiz_name" id="quiz_name" class="form-control" /></p>
          <br />
          <input type="hidden" name="action" id="action" />
          <input type="hidden" name="old_quiz_name" id="old_quiz_name" />
          <input type="button" name="Quiz_button" id="Quiz_button" class="btn btn-info" value="Add" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
 
  <div id="questionmodal" class="modal fade" role="dialog">
 <div class="modal-dialog ">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title" id="change_modal_title">Question  </h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body">
    <form method="post" id="upload_form" enctype='multipart/form-data'>
     <div class="card-body">
        <div class="form-group">
            <label>Add Question</label>
            <input type="text" name="Question" class="form-control" id="Question" maxlength="200" placeholder="Question" required></input>
        </div>
        <div class="form-group">
            <label>Add Option 1</label>
            <input type="text" name="op1" class="form-control" op1-id="op1" maxlength="60" placeholder="Option 1" required></input>
        </div>
        <div class="form-group">
            <label>Add Option 2</label>
            <input type="text" name="op2" class="form-control" op2-id="op2" maxlength="60" placeholder="Option 2" required></input>
        </div>
        <div class="form-group">
            <label>Add Option 3</label>
            <input type="text" name="op3" class="form-control" op3-id="op3" maxlength="60" placeholder="Option 3" required></input>
        </div>
        <div class="form-group">
            <label>Add Option 4</label>
            <input type="text" name="op4" class="form-control" op4-id="op4" maxlength="60" placeholder="Option 4" required></input>
        </div>
        <div class="form-group">
            <label>Add Answer</label>
            <input type="text" name="Answer" class="form-control" id="Answer" maxlength="60"placeholder="Answer" required></input>
            <input type="hidden" name="hidden_quiz_name" id="hidden_quiz_name" />
        </div>
        <div class="pt-3" >
        <input type="submit" name="upload_button" class="btn btn-info" value="Add" />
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

<div id="questionlistmodal" class="modal fade " role="dialog">
 <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <div class="modal-header">
   <h4 class="modal-title">Question List</h4>
    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
   </div>
   <div class="modal-body" width="500%" id="question_list">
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
  $('#action').val("add");
  $('#quiz_name').val('');
  $('#Quiz_button').val('Add');
  $('#QuizModal').modal('show');
  $('#old_quiz_name').val('');

 });
 
  
 $(document).on('click', '#Quiz_button', function(){
  var quiz_name = $('#quiz_name').val();
  var old_quiz_name = $('#old_quiz_name').val();
  var action = $('#action').val();
  if(quiz_name != '')
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{quiz_name:quiz_name, old_quiz_name:old_quiz_name, action:action},
    success:function(data)
    {
     $('#QuizModal').modal('hide');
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
  var quiz_name = $(this).data("name");
  $('#old_quiz_name').val(quiz_name);
  $('#quiz_name').val(quiz_name);
  $('#action').val("change");
  $('#QuizModal').modal("show");
  $('#Quiz_button').val('Change');
  $('#change_title').text("Change Quiz Name");

 });
 
 $(document).on("click", ".delete", function(){
  var quiz_name = $(this).data("name");
  var action = "delete";
  if(confirm("Are you sure you want to remove it?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{quiz_name:quiz_name, action:action},
    success:function(data)
    {
     load_folder_list();
     alert(data);
    }
   });
  }
 });
 
 $(document).on('click', '.add', function(){

  var quiz_name = $(this).data("name");
  var question = $(this).data("id");
  var op1 = $(this).data("op1-id");
  var op2 = $(this).data("op2-id");
  var op3 = $(this).data("op3-id");
  var op4 = $(this).data("op4-id");
  var answer = $(this).data("id");

  $('#change_modal_title').text(quiz_name);
  $('#hidden_quiz_name').val(quiz_name);
  $('#op1').val(op1);
  $('#op2').val(op2);
  $('#op3').val(op3);
  $('#op4').val(op4);
  $('#Question').val(question);
  $('#Answer').val(answer);
  $('#questionmodal').modal('show');

 });
 
 $('#upload_form').on('submit', function(){
  $.ajax({
   url:"add_quiz.php",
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
 
 $(document).on('click', '.view_question', function(){
  var question = $(this).data("name");
  var action = "fetch_files";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{action:action, question:question},
   success:function(data)
   {
    $('#question_list').html(data);
    $('#questionlistmodal').modal('show');
   }
  });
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

 $(document).on('click', '.remove_question', function(){

  var question = $(this).attr("id");

  var action = "remove_question";
  if(confirm("Are you sure you want to remove this file?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{question:question, action:action},
    success:function(data)
    {
     alert(data);
     $('#questionlistmodal').modal('hide');
     load_folder_list();
    }
   });
  }
 });

$(document).on('blur', '.change_question', function(){
  
  var question_id = $(this).data("question_id");
  var new_question_name = $(this).text();

  var action = "change_question";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{question_id:question_id,new_question_name:new_question_name, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 $(document).on('blur', '.option1', function(){
  var op1_id = $(this).data("op1_id");
  var new_op1 = $(this).text();
  var action = "option1";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{op1_id:op1_id,new_op1:new_op1, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 $(document).on('blur', '.option2', function(){
  var op2_id = $(this).data("op2_id");
  var new_op2 = $(this).text();
  var action = "option2";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{op2_id:op2_id,new_op2:new_op2, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 $(document).on('blur', '.option3', function(){
  var op3_id = $(this).data("op3_id");
  var new_op3 = $(this).text();
  var action = "option3";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{op3_id:op3_id,new_op3:new_op3, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 $(document).on('blur', '.option4', function(){
  var op4_id = $(this).data("op4_id");
  var new_op4 = $(this).text();
  var action = "option4";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{op4_id:op4_id,new_op4:new_op4, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });
 $(document).on('blur', '.answer', function(){
  var answer_id = $(this).data("answer_id");
  var new_ans = $(this).text();
  var action = "answer";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{answer_id:answer_id,new_ans:new_ans, action:action},
   success:function(data)
   {
    alert(data);
   }
  });
 });

});
</script>