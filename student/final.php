<?php

include "include/navbar.php";

$newval = $_GET['title'];

$newtotal = $_GET['total'];

$correct_var = $_SESSION['correct'];

$percent = ($correct_var / $newtotal) * 100;

?>
<SCRIPT type="text/javascript">
	window.history.forward();
	function noBack() 
  {
     window.history.forward(); 
     }
</SCRIPT>
<div class="content-wrapper" style="padding-top:5%;">
    <section class="content">
        <div class="card py-5">
		<main>
				<div class="container text-center">
					<h2>Your Result For <?php echo $newval;?> Quiz</h2>
					<p>Congratulation You have completed this Quiz succesfully.</p>
					<p><strong>Your Score</strong><br/><?php echo $correct_var;?> of <?php echo $newtotal;?></p>
					<p><strong>%<?php echo $percent;?></strong></p>
				</div>
				<?php 
                    $query = mysqli_query($conn, "SELECT * FROM question_list WHERE title='$newval'");
                    $row2 = mysqli_fetch_assoc($query);
                ?>
				<div class="container text-center"> 
				<button class="btn btn-success" onclick="location.href='correct_answer.php?title=<?php echo $newval ?>'">View Correct Answer</button>
				<button class="btn btn-success" onclick="location.href='start_quiz.php?title=<?php echo $newval ?>&question_no=<?php echo $row2['question_no']; ?>'">Try Again</button>
				<button class="btn btn-success" onclick="location.href='student_quiz.php'">Back To Quiz</button>
				</div>
		</main>
	</div>
    </section>
</div>
<?php unset($_SESSION['correct']); ?>

<script type="text/javascript">
function disableF5(e) { if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 82) e.preventDefault(); };

$(document).ready(function(){
     $(document).on("keydown", disableF5);
});
</script>