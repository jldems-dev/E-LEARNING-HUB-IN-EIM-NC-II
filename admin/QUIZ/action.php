<?php
include "../../connection.php";  

if(isset($_POST["action"])){

 if($_POST["action"] == "fetch"){

      $output = '
      <table class="table table-striped projects">
      <tr>
      <th>#</th>
      <th>Quiz Name</th>
      <th>Total Question</th>
      <th>Update</th>
      <th>Question</th>
      <th>Delete</th>
      </tr>
      ';

      
      $my_quiz = mysqli_query ($conn,"SELECT * FROM quiz_list");
      $count=1;
      $isquiz = true;

   while($row = mysqli_fetch_assoc($my_quiz)){

      $isquiz = false;
      $items = mysqli_query($conn,"SELECT count(title) as item_count from question_list where title = '".$row['title']."' ")->fetch_array()['item_count'];
    

      $output .= '
      <tr>
      <td>'.$count++.'</td>
      <td>'.$row['title'].'</td>
      <td>'.$items.'</td>
      <td><button type="button" name="update" data-name="'.$row['title'].'" class="update btn btn-warning btn-xs">Update</button></td>
      <td><button type="button" name="add" data-name="'.$row['title'].'" class="add btn btn-info btn-xs">Add</button>
      <button type="button" name="view_question" data-name="'.$row['title'].'" class="view_question btn btn-default btn-xs">View</button></td>
      <td><button type="button" name="delete" data-name="'.$row['title'].'" class="delete btn btn-danger btn-xs">Delete</button></td>
      </tr>';

    }if($isquiz){

      $output .= '
      <tr>
       <td colspan="6" class="text-center">No Quiz Found</td>
      </tr>
     ';

      }

      $output .= '</table';
      echo $output;
 }

 if($_POST["action"] == "fetch_files"){

      $val_question = $_POST['question'];

      $output = '
      <table class="table table-bordered table-striped">
      <tr>
   
      <th>#</th>
      <th>Question</th>
      <th>Op1</th>
      <th>Op2</th>
      <th>Op3</th>
      <th>Op4</th>
      <th>Answer</th>
      <th>Remove</th>
      </tr>
      ';

      $vali =  mysqli_query($conn, "SELECT * FROM question_list WHERE title = '$val_question'");

      $isque = true;

   while($row = mysqli_fetch_assoc($vali)){

      $isque = false;

      $output .= '
      <tr>
      <td>'.$row['question_no'].'</td>
      <td contenteditable="true"  data-question_id = "'.$row['id'].'" class="change_question">'.$row['question'].'</td>
      <td contenteditable="true"   data-op1_id = "'.$row['id'].'" class="option1">'.$row['op1'].'</td>
      <td contenteditable="true"  data-op2_id = "'.$row['id'].'" class="option2">'.$row['op2'].'</td>
      <td contenteditable="true"   data-op3_id = "'.$row['id'].'" class="option3">'.$row['op3'].'</td>
      <td contenteditable="true"  data-op4_id = "'.$row['id'].'" class="option4">'.$row['op4'].'</td>
      <td contenteditable="true"   data-answer_id = "'.$row['id'].'" class="answer">'.$row['answer'].'</td>
      <td><button name="remove_question" class="remove_question btn btn-danger btn-xs" id ="'.$row['question'].'">Remove</button></td>
      </tr>
      ';

    }if($isque){

      $output .= '
      <tr>
      <td colspan="10" class="text-center">No Question Found</td>
      </tr>
      ';
      }

      $output .='</table>';
      echo $output;

 }

 if($_POST["action"] == "add"){
    
   $val_quiz_name = ucwords($_POST["quiz_name"]);
   $check = mysqli_query($conn,"INSERT INTO quiz_list (title) VALUES ('$val_quiz_name')") or die(mysqli_error($conn));

   if($check == true){
      echo 'Quiz Added';
   }
  

 }

 if($_POST["action"] == "change"){

  if(!file_exists($_POST["quiz_name"])){
   
    $val2_quizname = ucwords($_POST["quiz_name"]);

   mysqli_query($conn,"UPDATE quiz_list  SET title = '$val2_quizname'");
  
   echo 'Quiz Name Change';

  }else{

   echo 'Quiz Already Added!';
  }
 }

 if($_POST["action"] == "delete"){

    $val3_quiz_name = $_POST['quiz_name'];

    mysqli_query($conn,"DELETE FROM quiz_list  WHERE title = '$val3_quiz_name'");
    mysqli_query($conn,"DELETE FROM question_list  WHERE title = '$val3_quiz_name'");

    echo ' Quiz Deleted';
 
 }
 if($_POST["action"] == "remove_question"){

  if(isset($_POST["question"])){

    $val_question = $_POST['question'];

    $sql = mysqli_query($conn,"DELETE FROM question_list WHERE question = '$val_question'");
   echo 'Question Remove';
  }
 }

 if($_POST["action"] == "change_question"){

    mysqli_query($conn,"UPDATE question_list  SET question = '$_POST[new_question_name]' WHERE id = '$_POST[question_id]'") or die(mysqli_error($conn));
    echo 'Question Change Successfully';
 }
 if($_POST["action"] == "option1"){

    mysqli_query($conn,"UPDATE question_list  SET op1 = '$_POST[new_op1]' WHERE id = '$_POST[op1_id]'") or die(mysqli_error($conn));
    echo 'Option 1 Change Successfully';
 }
 if($_POST["action"] == "option2"){

    mysqli_query($conn,"UPDATE question_list  SET op2 = '$_POST[new_op2]' WHERE id = '$_POST[op2_id]'") or die(mysqli_error($conn));
    echo 'Option 2 Change Successfully';
 }
 if($_POST["action"] == "option3"){

    mysqli_query($conn,"UPDATE question_list  SET op3 = '$_POST[new_op3]' WHERE id = '$_POST[op3_id]'") or die(mysqli_error($conn));
    echo 'Option 3 Change Successfully';
 }
 if($_POST["action"] == "option4"){

    mysqli_query($conn,"UPDATE question_list  SET op4 = '$_POST[new_op4]' WHERE id = '$_POST[op4_id]'") or die(mysqli_error($conn));
    echo 'Option 4 Change Successfully';
 }
 if($_POST["action"] == "answer"){
    
    mysqli_query($conn,"UPDATE question_list  SET answer = '$_POST[new_ans]' WHERE id = '$_POST[answer_id]'") or die(mysqli_error($conn));
    echo 'Answer Change Successfully';
 }
}

?>