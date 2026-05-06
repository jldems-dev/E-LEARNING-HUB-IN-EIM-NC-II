<?php
include "include/navbar.php";
?>
<div class="content-wrapper mt-4">
    <section class="content">
      <div class="card">
        <div class="card pl-3 py-2 pr-5 bg-danger">
            <div>
            <a class="text-left h3"><i class="fas fa-file-pdf"></i>&nbsp;PDF FILES</a>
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
                            
                        $pdf_filename = mysqli_query($conn, "SELECT * FROM pdf_filename");
                        $ispdf=true;

                      while ($row = mysqli_fetch_assoc($pdf_filename)) {

                        $new_var = $row['foldername'];
                        
                        $pdf = mysqli_query($conn, "SELECT * FROM pdf WHERE foldername = '$new_var'");

                        while ($row2 = mysqli_fetch_assoc($pdf)) {
                          $ispdf=false;
                                ?>
                    <tr>
                        <td><a><?php echo $count++;?></a></td>
                        <td><a><?php echo $row['foldername'];?></a></td>
                        <td><a><?php echo $row2['pdf_name'];?></a></td>
                        <td class="project-actions text-center">
                            <a  type="button" class="open_file btn btn-primary btn-sm" name="open_file" id="<?php echo $row2['pdf_pth'];?>"><i class="fas fa-eye"></i></a>
                            <a  class="btn btn-success btn-sm" href="../admin/PDF/<?php echo $row2['pdf_pth'];?>" download="NCII FILE" ><i class="fas fa-file-download"></i> Download</a>
                        </td>
                    </tr>                  
                    <?php
                             }
                             
                             }if($ispdf){
                              echo "
                              <tr>
                              <td colspan='10' class ='text-center'>No PDF Lessons</td>
                              </tr> 
                              ";
                             }
                    
                      ?>
                </tbody>
            </table>
          </div>
    </section>
</div>
    </div>
      </div><div id="viewfilemodal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="opens">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </div>

<script>
  $(document).on('click', '.open_file', function(){
    var path = $(this).attr("id");
    var action = "open";
    $.ajax({
      url:"action.php",
      method:"POST",
      data:{path:path,action:action},
      success:function(data)
      {
      $('#opens').html(data);
      $('#viewfilemodal').modal('show');
      }
    });
  });
</script>