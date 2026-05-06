<?php

include "include/navbar.php";
include "style.php";

    $val_title = $_GET['title'];
    $number = $_GET['question_no'];

    $query = mysqli_query($conn, "SELECT * FROM question_list WHERE title = '$val_title' AND question_no = '$number'");
    $row = mysqli_fetch_assoc($query);
    $items = mysqli_query($conn,"SELECT count(title) as item_count from question_list where title = '$val_title' ")->fetch_array()['item_count'];
?>
<div class="content-wrapper mt-2">
    <section class="content">
        <div class="card">
            <div class="card pl-3 py-2 pr-5">
                <div>
                <a class="text-left h3" width="50%">Quiz </a>
                </div>
            </div>
            <div class="card-body p-2">
                <div class="py-4">
                    <h3 class="title"><?php echo $val_title;?>&nbsp; Quiz</h3>
                </div>
            </div>
            <div class="card col-sm-6 mx-auto">
                <main>
                <div id="quizmain">
                    <div id="quizcontainer">
                            <h3 class="current py-4">Question <?php echo $number; ?> of <?php echo $items; ?>:</h3>
                            <p class="question" style ="color:red; font-size:20px"><?php echo $row['question']; ?></p>
                            <form role="form" id="quizform" name="quizform" method="POST" action="process_quiz.php">
                            <div style="position:relative;width:100%;">
                            <div id="altcontainer" class="notranslate">
                                    <label class='radiocontainer'>
                                    <input type="radio" name="choice" value="<?php echo $row['op1']; ?>"><?php echo $row['op1']; ?><span class='checkmark'></span></label></label>
                                    <label class='radiocontainer'>
                                    <input type="radio" name="choice" value="<?php echo $row['op2']; ?>"><?php echo $row['op2']; ?><span class='checkmark'></span></label>
                                    <label class='radiocontainer'>
                                    <input type="radio" name="choice" value="<?php echo $row['op3']; ?>"><?php echo $row['op3']; ?><span class='checkmark'></span></label>
                                    <label class='radiocontainer'>
                                    <input type="radio" name="choice" value="<?php echo $row['op4']; ?>"><?php echo $row['op4']; ?><span class='checkmark'></span></label>
                                <input type="hidden" name="question_no" id="question_no" value="<?php echo $number;?>">
                                <input type="hidden" name="title" id="title" value="<?php echo $val_title;?>">
                                <input type="hidden" name="answer" id="answer" value="<?php echo $row['answer']; ?>">
                                <div id="answerbuttoncontainer">
                                <button type="submit" class="answerbutton btn btn-success px-3" name="submit" value="Next">Next&nbsp;<i class="fas fa-arrow-circle-right"></i></button>
                                </div>
                            </div>
                            </div>
                            </form>
                    </div>
                </div>
                </main>
            </div>
        </div>
    </section>
</div>