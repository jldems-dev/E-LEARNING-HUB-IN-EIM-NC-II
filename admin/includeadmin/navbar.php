<?php

include "../connection.php";

$level = isset($_SESSION['type']) ? $_SESSION['type']: null;

    if($level == null){

        header('location:../index.php');

    }else if($level != 'admin'){
        header('location:../'.$level.'');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="../../js/jquery.min.js"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href = "../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/adminlte.min.css">
  <link rel="stylesheet" href="../css/toastr.min.cs">
  <link rel="stylesheet" href="../css/bootstrap-4.min.css">

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">


  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <a class="nav-link px-4 " data-toggle="dropdown" href="#"><i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;<?php echo $_SESSION['type'];?></a>
      <div class="dropdown-menu dropdown-menu-sm">
            <a href="settings.php" class="dropdown-item"><i class="fas fa-cogs"></i>&nbsp;Settings</a>
            <div class="dropdown-divider"></div>
            <a href="../logout.php" class="dropdown-item"><i class="fas fa-sign-out-alt"></i>&nbsp;Logout</a>
      </div>
    </li>

      <li class="nav-item">
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>
    </ul>
  </nav>
 
  <aside class="main-sidebar sidebar-light-primary elevation-4">
    <a href="index.php" class="brand-link">
      <strong>
      <span class="brand-text font-bold-light ml-5">E-LEARNING HUB</span>
      <div class="">
        <img src="../admin/Logo/logoNNSCST.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-1" height="60" width="60">
        <span class="brand-text font-bold-light ml-2">IN</span>
      </div>
      <div class="ml-5">
        <span class="brand-text font-bold-light">EIM NC II</span>
      </div>
      </strong>
    </a>
    <div class="sidebar">
      <div class="form-inline mt-4 mb-4">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>
  
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item menu-open">
            <a href="#" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard<i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview ml-1">
              <li class="nav-item">
                <a href="Tools/index.php" class="nav-link"><i class="fas fa-tools"></i>
                  <p class="ml-2">Tools</p>
                </a>
              </li>
              <li class="nav-item">
                  <a href="#" class="nav-link"><i class="fas fa-chalkboard"></i>
                    <p class="ml-2">Learning Marterials<i class="right fas fa-angle-left"></i></p>
                  </a>
                  <ul class="nav nav-treeview ml-2 ">
                      <li class="nav-item">
                        <a href="PDF/index.php" class="nav-link"><i class="fas fa-file-pdf"></i>
                          <p class="ml-2">PDF Documentation</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="VIDEODEMO/index.php" class="nav-link"><i class="fas fa-file-video"></i>
                          <p class="ml-2">Video Demonstration</p>
                        </a>
                      </li>
                  </ul>
              </li>
              <li class="nav-item">
                <a href="QUIZ/index.php" class="nav-link"><i class="fas fa-question-circle"></i>
                  <p class="ml-2">Quiz or Mock Quiz</p>
                </a>
              </li>
            </ul>
          </li>
          <a href="../logout.php" class="nav-link mt-5"><i class="fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
        </ul>
      </nav>
    </div>
  </aside>
<?php
    include "includeadmin/script.php";
?>
