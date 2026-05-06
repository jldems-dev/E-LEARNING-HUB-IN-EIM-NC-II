<?php 
include '../connection.php'; 

	if(!isset($_SESSION['correct'])){
	
		$_SESSION['correct'] = 0;
	}
 	if($_POST){

	$title = $_POST['title'];

	$query = mysqli_query($conn,"SELECT * FROM question_list WHERE title='$title'");
	$total_questions = mysqli_num_rows($query);


	$number = $_POST['question_no'];
	$answer = $_POST['answer'];
	$selected_choice = $_POST['choice'];
	
	$next = $number + 1;

	$result = mysqli_query($conn, "SELECT * FROM question_list WHERE title = '$title' AND question_no = '$number'");
	$row = mysqli_fetch_assoc($result);

	$correct_answer = $row['answer'];
	
	
	if($selected_choice == $correct_answer){

		$_SESSION['correct']++;

	}

	if($number == $total_questions){
		header("LOCATION: final.php?title=$title&total=$total_questions");
	}else{
		header("LOCATION: start_quiz.php?title=$title&question_no=$next");
	}
	 
 }
?>