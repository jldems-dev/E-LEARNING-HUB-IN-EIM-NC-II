<?php

include "../../connection.php";

if(isset($_POST["action"])){

   if($_POST["action"] == "fetch"){
   

      $output = '   
      <table class="table table-striped projects">
      <tr >
      <th>#</th>
      <th >Album Name</th>
      <th>Image</th>
      <th class="text-center">Update</th>
      <th class="text-center"">Upload</th>
      <th class="text-center"">View</th>
      <th class="text-center"">Delete</th>
      </tr>
      ';
   

      $myfoldername = mysqli_query ($conn,"SELECT * FROM filename");
      $count=1;

      $isEmpty = true;

   while ($row = mysqli_fetch_assoc($myfoldername)){

      $isEmpty = false;

      $val_folder = $row['foldername'];

      $images1 = mysqli_query($conn, "SELECT * FROM image where foldername = '$val_folder' order by id");
      $row1 = mysqli_num_rows($images1);

      $output .= '
      <tr>
      <td>'.$count++.'</td>
      <td>'.$val_folder.'</td>
      <td>'.$row1.'</td>
      <td class="text-center"><button type="button" name="update" data-name="'.$val_folder.'" class="update btn btn-warning btn-xs">Update</button></td>
      <td class="text-center"><button type="button" name="upload" data-name="'.$val_folder.'" class="upload btn btn-info btn-xs">Upload Image</button></td>
      <td class="text-center"><button type="button" name="view_files" data-name="'.$val_folder.'" class="view_files btn btn-default btn-xs">View Image</button></td>
      <td class="text-center"><button type="button" name="delete" id="'.$val_folder.'" class="delete btn btn-danger btn-xs">Delete</button></td>
      ';  
        
 
    }if($isEmpty){

      $output .= '
      <tr>
       <td colspan="10" class="text-center">No Album Found</td>
      </tr>';
   }
      $output .= '
      </tr>
      </table';
      echo $output;
 }
 if($_POST["action"] == "fetch_files"){

   $val_newfolder = $_POST['folder_name'];

   $output = '
   <table class="table table-bordered table-striped">
   <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Description</th>
      <th>Delete</th>
   </tr>
  ';
   $vali =  mysqli_query($conn, "SELECT * FROM image WHERE foldername = '$val_newfolder'");

   $isimage = true;
   while($row = mysqli_fetch_assoc($vali)){
      $isimage = false;
    $output .= '
    <tr>
     <td><a href="'.$row['imagepth'].'" ><img src="'.$row['imagepth'].'" class="img-thumbnail" height="50" width="50" /></a></td>
     <td contenteditable="true" data-id="'.$row["id"].'"  class="change_file_name">'.$row['name'].'</td>
     <td contenteditable="true" data-description_id="'.$row["id"].'" class="change_description">'.$row['description'].'</td>
     <td><button name="remove_file" class="remove_file btn btn-danger btn-xs" id ="'.$row['imagepth'].'">Remove</button></td>
    </tr>
    ';
    }if($isimage){

      $output .= '
      <tr>
       <td colspan="6" class="text-center">No Image Found</td>
      </tr>';
  }

   $output .='</table>';
   echo $output;

 }
 if($_POST["action"] == "create"){

  if(!file_exists($_POST["folder_name"])){

      $foldername = ucwords($_POST["folder_name"]);
      
      $sql = mysqli_query($conn,"INSERT INTO filename (foldername) VALUES ('$foldername')");

      echo 'Folder Created';
      }else{
      echo 'Folder Already Created';
      }
   }

 if($_POST["action"] == "change"){

   if(!file_exists($_POST["folder_name"])){

      $val2_foldername = ucwords($_POST["folder_name"]);

      mysqli_query($conn,"UPDATE filename  SET foldername = '$val2_foldername'");
      mysqli_query($conn,"UPDATE image SET foldername = '$val2_foldername'");
      
      echo 'Album Name Change';
   }else{
      
      echo 'Album Already Created';
   }
 }

   if($_POST["action"] == "delete"){

      $val_foldername = $_POST['folder_name'];

      $query2 = mysqli_query($conn,"SELECT * FROM image WHERE foldername = '$val_foldername'");

      while($r = mysqli_fetch_assoc($query2)){
         unlink($r["imagepth"]);
      }

      mysqli_query($conn,"DELETE FROM filename  WHERE foldername = '$val_foldername'");
      mysqli_query($conn,"DELETE FROM image  WHERE foldername = '$val_foldername'");

      echo "$val_foldername";
      echo ' Album Deleted';
   }
 
 
 if($_POST["action"] == "remove_file"){

    if(file_exists($_POST["path"])){

        unlink($_POST["path"]);
        echo 'Image Deleted';
    }
    
    $val_path = $_POST['path'];
 
    $sql = mysqli_query($conn,"DELETE FROM image WHERE imagepth = '$val_path'");

 }

 if($_POST["action"] == "change_file_name"){

    $new_var_name = $_POST["var_id"];
    $new_name = strtoupper($_POST["new_file_name"]);

    $result = mysqli_query($conn,"UPDATE image  SET name = '$new_name' WHERE id = '$new_var_name'");

  if($result == TRUE){

   echo 'Name change successfully';

  }else{
     
   echo 'There is an error';

  }
 }

 if($_POST["action"] == "change_description"){

    $new_id_name = $_POST["var_description_id"];
    $new_description =  mysqli_real_escape_string($conn,$_POST["new_description_name"]);

   $result = mysqli_query($conn,"UPDATE image  SET description = '$new_description' WHERE id='$new_id_name'");

   if($result == TRUE){
      echo 'Description change successfully';
   }else{
      echo 'There is an error';
   }
 }

}
?>
