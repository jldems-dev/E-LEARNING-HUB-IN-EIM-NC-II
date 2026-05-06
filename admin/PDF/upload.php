<?php

include "../../connection.php";

if($_FILES["upload_file"]["name"] != '')
{

 $data = explode(".", $_FILES["upload_file"]["name"]);
 $extension = $data[1];
 $allowed_extension = array("pdf", "doc", "docx");

 $foldername = $_POST["hidden_folder_name"];

 if(in_array($extension, $allowed_extension)){

    $new_file_name = rand() . '.' . $extension;
    $path =   'PDF_files/' . $new_file_name;

    mysqli_query($conn,"INSERT INTO pdf (pdf_pth,pdf_name,foldername) VALUES ('$path','$new_file_name','$foldername')");

    if(move_uploaded_file($_FILES["upload_file"]["tmp_name"], $path)){

    echo 'File Uploaded';
    
    }else{
    echo 'There is some error';
    }
 }else{
  echo 'Invalid File';
 }
 
}else{
 echo 'Please Select File';
}
?>
