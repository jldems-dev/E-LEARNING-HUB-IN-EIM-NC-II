<?php

include "../../connection.php";

if($_FILES["upload_file"]["name"] != '')
{
 
 $data = explode(".", $_FILES["upload_file"]["name"]);
 $extension = $data[1];
 $allowed_extension = array("jpg", "png","jpeg");

    if(in_array($extension, $allowed_extension))
    {
       
        $new_file_name =  rand().'.' . $extension;
        $path = 'images/' . $new_file_name;

        $foldername = $_POST["hidden_folder_name"];
        $dc = mysqli_real_escape_string($conn,$_POST['description']);
        $imagename = strtoupper($_POST['Name']);

            if(move_uploaded_file($_FILES["upload_file"]["tmp_name"], $path))
            {
                mysqli_query($conn,"INSERT INTO image (imagepth,description,foldername,name) VALUES ('$path','$dc','$foldername','$imagename')")or die(mysqli_error($conn));
                echo 'Image Uploaded';
            }else{
                echo 'There is some error';
                }
    }else{
        echo 'Invalid Image File';
        }
}else{
 echo 'Please Select Image';
}
?>