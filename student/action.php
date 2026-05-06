<?php

if(isset($_POST["action"]))
{
    if($_POST["action"]=="open"){
    $openfile = $_POST['path'];

    echo"$openfile";

    echo "
        <div class='x_content'>
            <div class='table-responsive'>
                    <div class='embed-responsive embed-responsive-16by9'>
                    <embed  src='../admin/PDF/$openfile' type='application/pdf' ></embed>
                    </div>
            </div>
        </div>
    ";
    }

    if($_POST["action"]=="open_video"){
        $openfile = $_POST['path'];
        echo "
            <div class='x_content'>
                <div class='table-responsive'>
                        <div class='embed-responsive embed-responsive-16by9'>
                        <embed  src='../admin/VIDEODEMO/$openfile' type='application/pdf' ></embed>
                        </div>
                </div>
            </div>
        ";
        }

if($_POST["action"] == "fetch_files")
{
    include_once "../connection.php";

    $val_newfolder = $_POST['folder_name'];
    $val_newname = $_POST['image_name'];
    $val_newpath = $_POST['image_path'];

    echo "
        <div class='card-body'>
            <a href='../admin/tools/$val_newpath'>
            <img  alt='$val_newname' src='../admin/tools/$val_newpath' width='250' height='250'></img>
            </a>
        </div>
    ";
}
}
?>
<style>
img {
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 5px;
  
}
img:hover {
  box-shadow: 0 0 2px 1px rgba(0, 140, 186, 0.5);
}
</style>