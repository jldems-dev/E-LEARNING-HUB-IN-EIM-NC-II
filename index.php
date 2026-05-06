<?php  

include "connection.php";

    if(isset($_POST['submit'])){

        $username = $_POST['user'];
        $password = md5($_POST['pass']);
   

        $sql = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' and pass = '$password'");
        
        if(mysqli_num_rows($sql)==1){
        $row = mysqli_fetch_assoc($sql);

        $_SESSION['username'] = $row['username'];
        $_SESSION['type'] = $row['type'];

        header('location: '.$row['type'].'');

        }else{
            $msg="<span style='color:red'>Invalid Login Details</span>";
        }
        
    }
    if(isset($_SESSION['type'])){
        header('location:'.$_SESSION['type'].'');   
    }
?>
<html lang="en">
    <head>
    <link rel="stylesheet" href = "css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet"/>
    </head>
    <body>
    <div class="container d-flex justify-content-center align-items-center "style="min-height: 100vh">
        <form class="border shadow p-3 rounded"
                action="index.php" 
                method="post" 
                style="width: 400px;">
                <p class="text-center"><img src="admin/Logo/logoNNSCST.png"   height="120" width="120"></p>
                <h2 class="text-center p-3">E-LEARNING HUB IN EIM NC II</h2>
                
                <?php if(isset($msg)):?>
                <tr>
                <td colspan="2" valign="top"><?php echo $msg;?></td>
                </tr>
                <?php endif; ?>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user"></i></span>
                    <input  type="text"  placeholder="Username" class="form-control" name="user" required>
                </div>
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-lock"></i></span>
                    <input  type="password" placeholder="Password" class="form-control" name="pass" required>
                </div>
                
                <div class ="d-flex justify-content-center">
                    <button type="submit" class="btn btn-success" name ="submit">LOGIN</button>
                </div>
        </form>
    </div>
    </body>
</html>