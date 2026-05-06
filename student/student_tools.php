<?php
include "include/navbar.php";
?>
<div class="content-wrapper mt-4">
  <section class="container-fluid"> 
    <div class="card card-solid">
    <div class="card pl-3 py-2 pr-5 bg-info">
            <div>
            <a class="text-left h3"><i class="fas fa-tools"></i>&nbsp;EIM NC II TOOLS</a>
            </div>
        </div>
      <div class="card-body pb-0">
        <div class="row">

                        <?php

                          $val_fldr = mysqli_query($conn, "SELECT * FROM filename");
                          $isimage = true;
                          while ($row = mysqli_fetch_assoc($val_fldr)){
                            
                            $val_fldr_in = $row['foldername'];

                            $val_image_sql = mysqli_query($conn, "SELECT * FROM image where foldername = '$val_fldr_in'");

                            while ($row2 = mysqli_fetch_assoc($val_image_sql)) {
                              $isimage = false;
                              $val_image_name = $row2['name'];
                              $val_dption = $row2['description'];
                              $val_image_path = $row2['imagepth'];
                          ?>
              <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                <div class="card bg-light d-flex flex-fill">
                  <div class="card-header text-muted border-bottom-0">Tools</div>
                    <div class="card-body pt-0">
                      <div class="row">
                        <div class="col-7">
                          <h4 class="lead" style="font-size:200%" ><b><?php echo "$val_image_name";?></b></h4>
                        </div>
                        <div class="col-5 text-center">
                          <img src="../admin/tools/<?php echo "$val_image_path";?>" alt="<?php echo "$val_image_name";?>" id="image" class="img-thumbnail" height="80" width="80" >
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <div class="text-right">
                        <a  class="view_tools btn btn-sm btn-primary" des = "<?php echo "$val_dption";?>" path = "<?php echo "$val_image_path";?>" data-name="<?php echo "$val_image_name";?>" data-id = "<?php echo "$val_fldr_in" ?>" data-toggle="modal" data-target="#viewtools"><i class="fas fa-eye"></i> View Tools</a>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
                   }
                          }
                        if($isimage){
                          echo "
                         <h4 colspan='6' class ='text-center'>No Tools Available</h4>
                         ";
                        }
                      ?>
        </div>
      </div>
    </div>
  </section>
</div>

        <div id="viewtools" class="modal fade"  role="dialog"> 
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
              <h4 class='modal-title' id="change_title">Tools</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span>&times;</span>
                </button>
              </div>
              <div class="card card-solid">
                <div class="card-body text-center">
                  <div class="row">
                    <div>
                      <div class="modal-body" id="tools">
                  </div>
                  <div class="row mt-4">
                    <nav class="w-100">
                      <div class="nav nav-tabs" id="product-tab" role="tablist">
                        <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Description</a>
                      </div>
                      <div class="tab-pane fade show active mt-5 text-left" role="tabpanel" id= "des" aria-labelledby="product-desc-tab">empty
                    </nav>
                    <div class="tab-content p-3" id="nav-tabContent">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> 
<script>
$(document).ready(function(){

$(document).on('click', '.view_tools', function(){

  var folder_name = $(this).data('id');
  var image_name = $(this).data('name');
  var image_path = $(this).attr('path');
  var image_des = $(this).attr('des');
  
  $('#change_title').text(image_name);
  $('#des').text(image_des);


  var action = "fetch_files";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{action:action, folder_name:folder_name, image_name:image_name, image_path:image_path, image_des:image_des},
   success:function(data)
   {
    $('#tools').html(data);
    $('#viewtools').modal('show');
   }
  });
 });
});
</script>