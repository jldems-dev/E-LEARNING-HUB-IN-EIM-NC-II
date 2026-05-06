<?php
include_once "../connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet"/>

  <link rel="stylesheet" href = "../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/adminlte.min.css">
  <link rel="stylesheet" href="../css/toastr.min.cs">
  <link rel="stylesheet" href="../css/bootstrap-4.min.css">
 
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a href="index.php" class="brand-link text-black" style="color: black">
        <span class="brand-text font-bold-light" ><strong>E-LEARNING HUB IN EIM NC II</strong></span>
        </a>
      </li>
    </ul>
  </nav>
  <aside class="main-sidebar sidebar-light-primary elevation-4">

    <p href="index.php" class="nav-link text-center" ><img src="../student/logo/logoNNSCST.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-1" style="opacity: .7" height="120" width="120"></p>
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
                <a href="student_tools.php" class="nav-link"><i class="fas fa-tools"></i>
                  <p class="ml-2"> EIM NC II Tools</p>
                </a>
              </li>
              <li class="nav-item">
                  <a href="#" class="nav-link"><i class="fas fa-chalkboard"></i>
                    <p class="ml-2">Marterials<i class="right fas fa-angle-left"></i></p>
                  </a>
                  <ul class="nav nav-treeview ml-2 ">
                      <li class="nav-item">
                        <a href="student_file.php" class="nav-link"><i class="fas fa-file-pdf"></i>
                          <p class="ml-2">View PDF</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="student_video.php" class="nav-link"><i class="fas fa-file-video"></i>
                          <p class="ml-2">View Video</p>
                        </a>
                      </li>
                  </ul>
              </li>
              <li class="nav-item">
                <a href="student_quiz.php" class="nav-link"><i class="fas fa-question-circle"></i>
                  <p class="ml-2">Mock Quiz</p>
                </a>
              </li>
            </ul>
          </li>
          <div class="px-4" style="padding-top:100%">
          <h4> <i class="fas fa-users"></i> Student Page</h4>
        </div>
        </ul>
      </nav>
    </div>
  </aside>
<?php
    include "include/script.php";
?>
