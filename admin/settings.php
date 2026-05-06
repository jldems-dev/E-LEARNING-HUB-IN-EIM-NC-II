<?php 

include "includeadmin/navbar.php";

$adminvar = $_SESSION['type'];

if(isset($_POST['updatepass'])){

    $oldPassword =  md5($_POST['old_password']);
    $newPassword = $_POST['new_password'];
    $cPassword = $_POST['confirm_password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE type='$adminvar'");
    $row = mysqli_fetch_assoc($query);

    if($oldPassword == $row["pass"]){
        if($newPassword == $cPassword) {

        mysqli_query($conn,"UPDATE admin set pass=MD5('$newPassword') WHERE type='$adminvar'");

        echo '<script>alert("Password Change Successfully")</script>';
        }
    }else{
        echo '<script>alert("Old Password Invalid")</script>';
    }
}

?>
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Settings</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">Dashboard / Settings</li>
            </ol>
          </div>
        </div>
      </div>  
  </div>

  <section class="content">
  <div class="card">
      <div class="card card pl-3 py-2 pr-5 bg-secondary">
        <div>
            <a class="text-left h3"><i class="fas fa-cogs"></i>&nbsp;Settings</a>
        </div>
      </div>

        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-sm-6">
                <div class="card">
                <form method="post" action="">
                    <div class="card-body">

                    <h3><?php echo $adminvar;?></h3></br>

                    <div class="form-group">
                        <label>Old Password</label>
                        <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Old Password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password" required> 
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"placeholder="Confirm Password" required>
                    </div>
                    </div>
                    <div class="card-footer">
                    <button type="submit" name="updatepass" class="btn btn-primary">Submit</button>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
  </section>