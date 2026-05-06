<?php

include "../../connection.php";

  $val_quiz_name = $_POST["hidden_quiz_name"];
  $val_op1 = $_POST["op1"];
  $val_op2 = $_POST["op2"];
  $val_op3 = $_POST["op3"];
  $val_op4 = $_POST["op4"];
  $val_question = $_POST["Question"];
  $val_answer = $_POST["Answer"];

  $loop=0;

    $count=0;

    $result = mysqli_query($conn, "SELECT * FROM question_list WHERE title = '$val_quiz_name' order by id asc")or die(mysqli_error($conn)); 
    $count = mysqli_num_rows($result);

    if($count == 0){

    }else{

    }
    while ($row = mysqli_fetch_array($result)){
      $loop=$loop+1;
      mysqli_query($conn, "UPDATE question_list SET question_no = '$loop' where id = $row[id]");
      
    }
  
    $loop=$loop+1;

  if(mysqli_query($conn, "INSERT INTO question_list (question_no,question,op1,op2,op3,op4,answer,title) VALUES('$loop','$val_question','$val_op1','$val_op2','$val_op3','$val_op4','$val_answer','$val_quiz_name')")){
    echo 'Quiz Add Successfully';
  }
  
?>