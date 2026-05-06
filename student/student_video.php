<?php
include "include/navbar.php";
?>
<div class="content-wrapper mt-4">
    <section class="content">
      <div class="card">
        <div class="card pl-3 py-2 pr-5 bg-success">
            <div>
            <a class="text-left h3"><i class="fas fa-file-video"></i>&nbsp;Video Files</a>
            </div>
        </div>
          <div class="card-body p-2">
            <table class="table table-striped projects">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lessons</th>
                        <th>Files</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                     <?php
                          $count = 1;
                            
                          $video_filename = mysqli_query($conn, "SELECT * FROM video_filename");
                          $isvideo=true;
  
                        while ($row = mysqli_fetch_assoc($video_filename)) {
  
                          $new_var = $row['foldername'];
                          
                          $video = mysqli_query($conn, "SELECT * FROM video WHERE foldername = '$new_var'");
  
                          while ($row2 = mysqli_fetch_assoc($video)) {
                            $isvideo=false;
                                ?>
                    <tr>
                        <td><a><?php echo $count++;?></a></td>
                        <td><a><?php echo $row['foldername'];?></a></td>
                        <td><a><?php echo $row2['video_name'];?></a></td>
                        <td class="project-actions text-center">
                            <a  class="video_name btn btn-primary btn-sm" name="video_name" id="<?php echo $row2['video_pth'];?>"><i class="fas fa-video"></i></a>
                            <a  class="btn btn-success btn-sm" href="../admin/VIDEODEMO/<?php echo $row2['video_pth'];?>" download="NCII VIDEO"><i class="fas fa-file-download"></i> Download</a>
                        </td>
                    </tr>                  
                    <?php
                              }
                             
                            }if($isvideo){
                             echo "
                             <tr>
                             <td colspan='10' class ='text-center'>No Video Lessons</td>
                             </tr> 
                             ";
                            }
                      ?>
                </tbody>
            </table>
          </div>
      </div>
    </section>
</div>    

    </div>
      </div><div id="viewfilemodal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
            <h4 class='modal-title' id="change_title">Video</h4>
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="opens_video">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    
<script>
  $(document).on('click', '.video_name', function(){
    var path = $(this).attr("id");
    var action = "open_video";
    $('#change_title').text(path);

    $.ajax({
      url:"action.php",
      method:"POST",
      data:{path:path,action:action},
      success:function(data)
      {
      $('#opens_video').html(data);
      $('#viewfilemodal').modal('show');
      }
    });
  });
</script>