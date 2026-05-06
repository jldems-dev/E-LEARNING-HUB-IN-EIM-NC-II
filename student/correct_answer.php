<?php
include "include/navbar.php";
include "style.php";

$title = $_GET['title'];

$query = mysqli_query($conn, "SELECT * FROM question_list WHERE title ='$title'");
?>

<div class="content-wrapper mt-2">
  <section class="content">
    <div class="card">
        <div class="card-body p-2">
          <div class="py-4">
            <h3 class="text-center"><?php echo $title;?></h3>
          </div>
        </div>
        <div class="card col-sm-6 mx-auto">
          <main>
            <div id="quizmain">
              <div id="quizcontainer">

              <?php
                  while ($row = mysqli_fetch_array($query)){
              ?>
                <h3 class="current pt-4">Question: <?php echo $row['question'];?></h3>
                  <p class="question"></p>
                    <form role="form" id="quizform" name="quizform" method="POST" action="process_quiz.php">
                      <div style="position:relative;width:100%;">
                      <div id="altcontainer" class="notranslate">
                          <label class='radiocontainer'>
                          <input type="text" name="choice" value="<?php echo $row['op1']; ?>"><?php echo $row['op1']; ?></label>
                          <label class='radiocontainer'>
                          <input type="text" name="choice" value="<?php echo $row['op2']; ?>"><?php echo $row['op2']; ?></label>
                          <label class='radiocontainer'>
                          <input type="text" name="choice" value="<?php echo $row['op3']; ?>"><?php echo $row['op3']; ?></label>
                          <label class='radiocontainer'>
                          <input type="text" name="choice" value="<?php echo $row['op4']; ?>"><?php echo $row['op4']; ?></label>
                          <label class='radiocontainer' style="background-color:red">
                          <input type="text" name="choice" value="<?php echo $row['op4']; ?>"><?php echo $row['answer']; ?></label>
                      </div>
                    </div>
                  </form>
                  <?php
                     }
                  ?>
              </div>
            </div>
          </main>
        </div>
        <div class="container text-center py-4"> 
        <a type="button" class= "btn btn-lg btn-success" href="index.php">Back to Dashboard</a>
        <a type="button" class= "btn btn-lg btn-success" href="student_quiz.php">Back to Quiz</a>
        </div>
    </div>
  </section>
</div>