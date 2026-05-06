<?php

include "../../connection.php";

if(isset($_POST["action"])){

 if($_POST["action"] == "fetch"){
 
        $output = '

        <table class="table table-striped projects">
        <tr>
            <th>#</th>
            <th>Folder Name</th>
            <th>PDF</th>
            <th class="text-center">Update</th>
            <th class="text-center">Upload File</th>
            <th class="text-center">View Image</th>
            <th class="text-center">Delete</th>
        </tr>
        ';

        $pdf_filename = mysqli_query ($conn,"SELECT * FROM pdf_filename");

       
        $count=1;

        $isEmpty = true;

    while ($row = mysqli_fetch_assoc($pdf_filename)){

        $new_val = $row['foldername'];

        $pdf_total = mysqli_query ($conn,"SELECT * FROM pdf WHERE foldername = '$new_val' order by id");
        $num = mysqli_num_rows($pdf_total);
    
        $isEmpty = false;
  
        $output .= '
        <tr>
        <td>'.$count++.'</td>
        <td>'.$row['foldername'].'</td>              
        <td>'.$num.'</td>              
        <td class="text-center"><button type="button" name="update" data-name="'.$row['foldername'].'" class="update btn btn-warning btn-xs">Update</button></td>
        <td class="text-center"><button type="button" name="upload" data-name="'.$row['foldername'].'" class="upload btn btn-info btn-xs">Upload File</button></td>
        <td class="text-center"><button type="button" name="view_files" data-name="'.$row['foldername'].'" class="view_files btn btn-default btn-xs">View Files</button></td>
        <td class="text-center"><button type="button" name="delete" id="'.$row['foldername'].'" class="delete btn btn-danger btn-xs">Delete</button></td>
        </tr>';

    }if($isEmpty){

    $output .= '
        <tr>
        <td colspan="8" class = "text-center">No Folder Found</td>
        </tr>
    ';
    }
  $output .= '</table';
  echo $output;
 }
 if($_POST["action"] == "fetch_files"){

  $pdf_data = $_POST["folder_name"];

  $output = '
  <table class="table table-bordered table-striped">
  <tr>
      <th>File Name</th>
      <th>Action</th>
      <th>Delete</th>
  </tr>
  ';

$val_pdf =  mysqli_query($conn, "SELECT * FROM pdf WHERE foldername = '$pdf_data'");

$ispdf=true;

while ($row = mysqli_fetch_assoc($val_pdf)){

$ispdf=false;
 
$output .= '
<tr>
<td contenteditable="true" data-id = "'.$row["id"].'" class="change_file_name">'.$row['pdf_name'].'</td>
<td><a type="button name="open_file" class="open_file btn btn-success btn-xs" id="'.$row['pdf_pth'].'">Open</a></td>
<td><button name="remove_file" class="remove_file btn btn-danger btn-xs" id="'.$row['pdf_pth'].'">Remove</button></td>
</tr
';

}if($ispdf){

  $output .= '
  <tr>
  <td colspan="6" class = "text-center">Empty</td>
  </tr>
  ';
  }
$output .='</table>';
echo $output;
}

 if($_POST["action"] == "create"){

    $foldername = ucwords($_POST["folder_name"]);

    if(!file_exists($_POST["folder_name"])) 
    {
    $sql = mysqli_query($conn,"INSERT INTO pdf_filename (foldername) VALUES ('$foldername')");
    echo 'Folder Created';
    }else{
    echo 'Folder Already Created';
    }
 }

 if($_POST["action"] == "change"){

  if(!file_exists($_POST["folder_name"])){

    $pdf_foldername = ucwords($_POST["folder_name"]);

    mysqli_query($conn,"UPDATE pdf_filename  SET foldername = '$pdf_foldername'");
    mysqli_query($conn,"UPDATE pdf SET foldername = '$pdf_foldername'");
   
   echo 'Folder Name Change';

  }else{

   echo 'Folder Already Created';
  }
 }

 if($_POST["action"] == "delete"){

    $files = $_POST["folder_name"];

    $query2 = mysqli_query($conn,"SELECT * FROM pdf WHERE foldername = '$files'");

  while ($row = mysqli_fetch_assoc($query2)) {

    unlink($row["pdf_pth"]);
  }
    mysqli_query($conn,"DELETE FROM pdf_filename  WHERE foldername = '$files'");
    mysqli_query($conn,"DELETE FROM pdf  WHERE foldername = '$files'");

    echo 'Folder Deleted';
    echo " $files";

 }
 
if($_POST["action"]=="open"){

    $newfile = $_POST['path'];
  
    echo "
        <div class='x_content'>
            <div class='table-responsive'>
                    <div class='embed-responsive embed-responsive-16by9'>
                    <embed src='$newfile' type='application/pdf'></embed>
                    </div>
            </div>
        </div>
    ";
 }

 if($_POST["action"] == "remove_file"){

    if(file_exists($_POST["path"])){
    unlink($_POST["path"]);
    echo 'File Deleted';
    }

    $val_path = $_POST['path'];

    mysqli_query($conn,"DELETE FROM pdf WHERE pdf_pth = '$val_path'");
 }

 if($_POST["action"] == "change_file_name"){
     
    $new_var_name = $_POST["var_id"];
    $new_name = $_POST["new_file_name"];

    $result = mysqli_query($conn,"UPDATE pdf  SET pdf_name = '$new_name' WHERE id = '$new_var_name'");
    
    if($result == TRUE){
    echo 'File name change successfully';
    }else{
    echo 'There is an error';
    }
 }

}

?>