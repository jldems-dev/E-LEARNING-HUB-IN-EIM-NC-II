<?php
include "include/navbar.php";
?>
<div class="content-wrapper mt-2">
    <section class="content">
      <div class="card">
        <div class="card pl-3 py-2 pr-5 bg-warning">
            <div>
            <a class="text-left h3"><i class="fas fa-question-circle"></i>&nbsp;Quiz</a>
            </div>
        </div>
        <div class="card-body p-2">
            <table class="table table-striped projects">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Quiz Name</th>
                        <th>Total Question</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                     <?php
                        
                        $my_quiz = mysqli_query ($conn,"SELECT * FROM quiz_list");
                        $count=1;
                      
                        if(mysqli_num_rows($my_quiz) > 0){
                        while($row = mysqli_fetch_assoc($my_quiz)){
                           
                            $items = mysqli_query($conn,"SELECT count(title) as item_count from question_list where title = '".$row['title']."' ")->fetch_array()['item_count'];
                    ?>
                    <tr>
                        <td><a><?php echo $count++;?></a></td>
                        <td><a><?php echo $row["title"];?></a></td>
                        <td><?php echo $items;?></td>
                        <td>
                            <?php 
                                $query = mysqli_query($conn, "SELECT * FROM question_list WHERE title='$row[title]'");
                                $row2 = mysqli_fetch_assoc($query);

                            ?>
                            <?php
                                if($row2['question_no'] > 0){
                            ?>
                            <input class="input" type="hidden" value="<?php echo $row2['question_no']; ?>">
                            <a  type="button" class=" btn btn-primary btn-sm"  href="start_quiz.php?title=<?php echo $row['title'];?>&question_no=<?php echo $row2['question_no'];?>">Start Quiz</a>
                            <?php
                                }
                            ?>
                        </td>
                    </tr>
                    <?php
                        }
                    }else{
                         echo "
                         <td colspan='6' class ='text-center'>No Quiz Available</td>
                         ";
                    }
                    ?>
                </tbody>
            </table>
          </div>
      </div>
    </section>
</div>